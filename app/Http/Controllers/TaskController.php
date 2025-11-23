<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use App\Models\TaskFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with(['project']);

        // Role-based filtering: non-admin hanya lihat tugas yang di-assign ke mereka
        if (Auth::user()->role !== 'admin') {
            $query->where('assigned_to', Auth::user()->nama);
        }

        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $query->where('nama_task', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan proyek
        if ($request->filled('project')) {
            $query->whereHas('project', function ($q) use ($request) {
                $q->where('nama_proyek', 'like', '%' . $request->project . '%');
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan prioritas (is_important)
        if ($request->filled('is_important')) {
            $query->where('is_important', $request->is_important == '1');
        }

        // Filter berdasarkan prioritas (jika important)
        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }

        $tasks = $query->orderBy('is_important', 'desc')
            ->orderBy('prioritas', 'desc')
            ->orderBy('deadline', 'asc')
            ->get();
        $projects = Project::all();

        return view('task.index', compact('tasks', 'projects'));
    }

    public function show($id)
    {
        $task = Task::with(['project', 'comments.user', 'timeTracking', 'files.uploader'])
            ->findOrFail($id);

        // Role-based access: non-admin hanya bisa lihat tugas mereka
        if (Auth::user()->role !== 'admin' && $task->assigned_to !== Auth::user()->nama) {
            abort(403, 'Anda tidak memiliki izin untuk melihat tugas ini');
        }

        return view('task.show', compact('task'));
    }
    // app/Http/Controllers/TaskController.php
    public function create(Request $request)
    {
        $projects = Project::whereIn('status', ['pending', 'in_progress'])->get();
        
        // Jika ada project_id dari parameter, set sebagai selected
        $selectedProjectId = $request->get('project_id');
        
        return view('task.create', compact('projects', 'selectedProjectId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_tugas' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'project_id' => 'required|exists:projects,project_id',
            'status' => 'required|in:pending,in_progress,review,completed',
            'tanggal_mulai' => 'nullable|date',
            'deadline' => 'required|date|after_or_equal:tanggal_mulai',
            // assigned_to dihapus - akan diisi setelah CPM PERT
            // prioritas akan diisi setelah CPM PERT
        ]);

        // Map the form fields to database fields
        // Priority dan assigned_to akan diisi setelah CPM PERT dihitung
        $taskData = [
            'nama_task' => $validated['judul_tugas'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'project_id' => $validated['project_id'],
            'status' => $validated['status'],
            'deadline' => $validated['deadline'],
            'assigned_to' => null, // Akan diisi setelah CPM PERT
            'prioritas' => null, // Akan diisi setelah CPM PERT
            'is_important' => false, // Default false, akan diisi setelah CPM PERT
        ];

        try {
            Task::create($taskData);
            
            // Redirect ke detail project jika dari project detail
            if ($request->has('from_project')) {
                return redirect()->route('project.show', $validated['project_id'])
                    ->with('success', 'Tugas berhasil dibuat!');
            }
            
            return redirect()->route('task.index')
                ->with('success', 'Tugas berhasil dibuat!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membuat tugas: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the Kanban board view
     */
    public function kanban(Request $request)
    {
        // Hanya admin yang bisa akses kanban (sudah di-handle oleh middleware, tapi double check)
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat mengakses kanban board');
        }

        $query = Task::with(['project', 'comments.user', 'files']);

        // Filter berdasarkan project jika dipilih
        if ($request->has('project_id') && $request->project_id) {
            $query->where('project_id', $request->project_id);
        }

        // Filter berdasarkan search
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_task', 'like', '%' . $request->search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
            });
        }

        // Order by important, prioritas, and deadline
        $tasks = $query->orderBy('is_important', 'desc')
            ->orderBy('prioritas', 'desc')
            ->orderBy('deadline', 'asc')
            ->get();

        $projects = Project::all();
        $teamMembers = User::all();

        return view('task.kanban-v2', compact('tasks', 'projects', 'teamMembers'));
    }

    /**
     * Update task status via AJAX (for drag & drop)
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $task = Task::findOrFail($id);
            $user = Auth::user();

            $validated = $request->validate([
                'status' => 'required|in:pending,in_progress,review,completed'
            ]);

            $newStatus = $validated['status'];
            $oldStatus = $task->status;

            // Jika berpindah dari review ke completed, harus di-approve admin dulu
            if ($oldStatus === 'review' && $newStatus === 'completed') {
                // Check jika user adalah admin
                if ($user->role !== 'admin') {
                    // Jika bukan admin, set status ke review dan minta approval
                    $task->status = 'review';
                    $task->approval_status = 'pending';
                    $task->save();

                    return response()->json([
                        'success' => false,
                        'message' => 'Tugas harus di-approve admin terlebih dahulu sebelum dapat diselesaikan.',
                        'requires_approval' => true
                    ], 403);
                } else {
                    // Admin langsung approve dan complete
                    $task->status = 'completed';
                    $task->approval_status = 'approved';
                    $task->approved_by = $user->id;
                    $task->approved_at = now();
                }
            } elseif ($oldStatus === 'completed' && $newStatus !== 'completed') {
                // Jika berpindah dari completed ke status lain, reset approval
                $task->approval_status = null;
                $task->approved_by = null;
                $task->approved_at = null;
                $task->status = $newStatus;
            } else {
                // Status change biasa
                $task->status = $newStatus;
                
                // Reset approval jika bukan completed
                if ($newStatus !== 'completed') {
                    $task->approval_status = null;
                    $task->approved_by = null;
                    $task->approved_at = null;
                }
            }

            $task->save();

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diupdate',
                'task' => $task
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal update status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get task detail for sidebar (AJAX)
     */
    public function getTaskDetail($id)
    {
        try {
            $task = Task::with(['project', 'comments.user'])->findOrFail($id);

            // Format task data for frontend
            $formattedTask = [
                'task_id' => $task->task_id,
                'nama_task' => $task->nama_task,
                'deskripsi' => $task->deskripsi ?? '',
                'status' => $task->status,
                'is_important' => $task->is_important ?? false,
                'prioritas' => $task->prioritas ?? null,
                'assigned_to' => $task->assigned_to ?? '',
                'deadline' => $task->deadline ? $task->deadline->format('Y-m-d') : '',
                'approval_status' => $task->approval_status ?? null,
                'approved_by' => $task->approver ? $task->approver->nama : null,
                'approved_at' => $task->approved_at ? $task->approved_at->format('Y-m-d H:i:s') : null,
                'approval_notes' => $task->approval_notes ?? null,
                'project' => $task->project ? [
                    'project_id' => $task->project->project_id,
                    'nama_proyek' => $task->project->nama_proyek
                ] : null,
                'files' => $task->files->map(function ($file) {
                    return [
                        'file_id' => $file->file_id,
                        'file_name' => $file->file_name,
                        'file_path' => asset('storage/' . $file->file_path),
                        'file_size' => $file->formatted_size ?? $file->file_size,
                        'uploaded_by' => $file->uploader ? $file->uploader->nama : 'Unknown',
                        'uploaded_at' => $file->created_at ? $file->created_at->diffForHumans() : 'Just now'
                    ];
                })->toArray(),
                'comments' => $task->comments->map(function ($comment) {
                    return [
                        'id' => $comment->comment_id ?? $comment->id,
                        'text' => $comment->content ?? $comment->komentar ?? $comment->text ?? '',
                        'user' => $comment->user ? ($comment->user->nama ?? 'Unknown') : 'Unknown',
                        'time' => $comment->created_at ? $comment->created_at->diffForHumans() : 'Just now'
                    ];
                })->toArray()
            ];

            return response()->json([
                'success' => true,
                'task' => $formattedTask
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Task not found: ' . $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update task field (inline editing)
     */
    public function updateField(Request $request, $id)
    {
        try {
            $task = Task::findOrFail($id);

            $field = $request->input('field');
            $value = $request->input('value');

            // Map field names (frontend -> database)
            $fieldMap = [
                'nama_task' => 'nama_task',
                'deskripsi' => 'deskripsi',
                'prioritas' => 'prioritas',
                'is_important' => 'is_important',
                'assigned_to' => 'assigned_to',
                'deadline' => 'deadline'
            ];

            // Get actual database field name
            $dbField = $fieldMap[$field] ?? $field;

            // Validate field is allowed to be updated
            $allowedFields = ['nama_task', 'deskripsi', 'prioritas', 'is_important', 'assigned_to', 'deadline'];
            
            // Special handling for is_important and prioritas
            if ($dbField === 'is_important') {
                $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                // Jika tidak important, set prioritas ke null
                if (!$value) {
                    $task->prioritas = null;
                }
            }

            if (!in_array($dbField, $allowedFields)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Field not allowed'
                ], 400);
            }

            // Special handling for prioritas
            if ($dbField === 'prioritas') {
                // Pastikan is_important = true jika prioritas di-set
                if ($value && !$task->is_important) {
                    $task->is_important = true;
                }
            }

            $task->$dbField = $value;
            $task->save();

            return response()->json([
                'success' => true,
                'message' => 'Task updated successfully',
                'task' => $task
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Duplicate task
     */
    public function duplicate($id)
    {
        try {
            $originalTask = Task::findOrFail($id);

            $newTask = $originalTask->replicate();
            $newTask->nama_task = $originalTask->nama_task . ' (Copy)';
            $newTask->status = 'pending';
            $newTask->save();

            return response()->json([
                'success' => true,
                'message' => 'Task duplicated successfully',
                'task' => $newTask
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to duplicate task'
            ], 500);
        }
    }

    /**
     * Bulk delete tasks
     */
    public function bulkDelete(Request $request)
    {
        try {
            $taskIds = $request->input('task_ids', []);

            Task::whereIn('task_id', $taskIds)->delete();

            return response()->json([
                'success' => true,
                'message' => count($taskIds) . ' tasks deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete tasks'
            ], 500);
        }
    }

    /**
     * Delete task
     */
    public function destroy($id)
    {
        try {
            $task = Task::findOrFail($id);
            $task->delete();

            return response()->json([
                'success' => true,
                'message' => 'Task deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete task'
            ], 500);
        }
    }

    /**
     * Approve task (admin only) - from review to completed
     */
    public function approveTask(Request $request, $id)
    {
        try {
            // Check if user is admin
            if (Auth::user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya admin yang dapat approve task'
                ], 403);
            }

            $task = Task::findOrFail($id);

            // Only approve tasks in review status
            if ($task->status !== 'review') {
                return response()->json([
                    'success' => false,
                    'message' => 'Task harus dalam status review untuk di-approve'
                ], 400);
            }

            $validated = $request->validate([
                'approval_status' => 'required|in:approved,rejected',
                'approval_notes' => 'nullable|string'
            ]);

            $task->approval_status = $validated['approval_status'];
            $task->approval_notes = $validated['approval_notes'] ?? null;

            if ($validated['approval_status'] === 'approved') {
                // Jika approved: Review -> Complete
                $task->status = 'completed';
                $task->approved_by = Auth::user()->id;
                $task->approved_at = now();
            } else {
                // Jika rejected: Review -> In Progress
                $task->status = 'in_progress';
                $task->approved_by = Auth::user()->id;
                $task->approved_at = now();
            }

            $task->save();

            return response()->json([
                'success' => true,
                'message' => 'Task berhasil di-' . ($validated['approval_status'] === 'approved' ? 'approve' : 'reject'),
                'task' => $task
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve task: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload file to task
     */
    public function uploadFile(Request $request, $id)
    {
        try {
            $task = Task::findOrFail($id);

            $validated = $request->validate([
                'file' => 'required|file|max:10240', // Max 10MB
                'description' => 'nullable|string|max:500'
            ]);

            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('task_files/' . $task->task_id, $fileName, 'public');

            $taskFile = TaskFile::create([
                'task_id' => $task->task_id,
                'uploaded_by' => Auth::user()->id,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'file_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'description' => $validated['description'] ?? null
            ]);

            return response()->json([
                'success' => true,
                'message' => 'File berhasil diupload',
                'file' => $taskFile
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload file: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete file from task
     */
    public function deleteFile($taskId, $fileId)
    {
        try {
            $task = Task::findOrFail($taskId);
            $taskFile = TaskFile::where('task_id', $task->task_id)
                ->where('file_id', $fileId)
                ->firstOrFail();

            // Check permission: admin atau yang upload file tersebut
            if (Auth::user()->role !== 'admin' && $taskFile->uploaded_by !== Auth::user()->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki izin untuk menghapus file ini'
                ], 403);
            }

            // Delete file from storage
            if (Storage::disk('public')->exists($taskFile->file_path)) {
                Storage::disk('public')->delete($taskFile->file_path);
            }

            $taskFile->delete();

            return response()->json([
                'success' => true,
                'message' => 'File berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete file: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Detail task page
     */
    public function detail($id)
    {
        $task = Task::with(['project', 'comments.user', 'files.uploader', 'approver'])
            ->findOrFail($id);

        // Role-based access: non-admin hanya bisa lihat tugas mereka
        if (Auth::user()->role !== 'admin' && $task->assigned_to !== Auth::user()->nama) {
            abort(403, 'Anda tidak memiliki izin untuk melihat tugas ini');
        }

        return view('task.detail', compact('task'));
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $task = Task::findOrFail($id);
        
        // Role-based access: non-admin hanya bisa edit tugas mereka
        if (Auth::user()->role !== 'admin' && $task->assigned_to !== Auth::user()->nama) {
            abort(403, 'Anda tidak memiliki izin untuk mengedit tugas ini');
        }

        $projects = Project::whereIn('status', ['pending', 'in_progress'])->get();
        $teamMembers = User::where('role', '!=', 'client')->get();

        return view('task.edit', compact('task', 'projects', 'teamMembers'));
    }

    /**
     * Update task
     */
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        // Role-based access: non-admin hanya bisa update tugas mereka
        if (Auth::user()->role !== 'admin' && $task->assigned_to !== Auth::user()->nama) {
            abort(403, 'Anda tidak memiliki izin untuk mengupdate tugas ini');
        }

        $validated = $request->validate([
            'judul_tugas' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'project_id' => 'required|exists:projects,project_id',
            'status' => 'required|in:pending,in_progress,review,completed',
            'deadline' => 'required|date',
            'assigned_to' => 'nullable|string', // Admin bisa assign setelah CPM PERT
            // prioritas dan is_important tidak di-edit manual, akan diisi setelah CPM PERT
        ]);

        // Map the form fields to database fields
        $task->nama_task = $validated['judul_tugas'];
        $task->deskripsi = $validated['deskripsi'] ?? null;
        $task->project_id = $validated['project_id'];
        $task->status = $validated['status'];
        $task->deadline = $validated['deadline'];
        
        // Assigned_to bisa diubah oleh admin setelah CPM PERT dihitung
        // Priority dan is_important akan diisi setelah CPM PERT, tidak diubah manual
        if (Auth::user()->role === 'admin') {
            $task->assigned_to = $validated['assigned_to'] ?? null;
        }

        try {
            $task->save();
            return redirect()->route('task.detail', $task->task_id)
                ->with('success', 'Tugas berhasil diupdate!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengupdate tugas: ' . $e->getMessage())
                ->withInput();
        }
    }
}
