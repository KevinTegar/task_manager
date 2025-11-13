<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Project;
use App\Models\User;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with(['project']);
        
        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $query->where('nama_task', 'like', '%' . $request->search . '%');
        }
        
        // Filter berdasarkan proyek
        if ($request->filled('project')) {
            $query->whereHas('project', function($q) use ($request) {
                $q->where('nama_proyek', 'like', '%' . $request->project . '%');
            });
        }
        
        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter berdasarkan prioritas
        if ($request->filled('priority')) {
            $query->where('task_priority', $request->priority);
        }
        
        $tasks = $query->orderBy('deadline', 'asc')->get();
        $projects = Project::all();
        
        return view('task.index', compact('tasks', 'projects'));
    }

    public function show($id)
    {
        $task = Task::with(['project', 'comments.user', 'timeTracking'])
            ->findOrFail($id);
            
        return view('task.show', compact('task'));
    }
    // app/Http/Controllers/TaskController.php
public function create()
{
    $projects = Project::whereIn('status', ['pending', 'in_progress'])->get();
    $teamMembers = User::where('role', '!=', 'client')->get(); // Adjust based on your user model
    
    return view('task.create', compact('projects', 'teamMembers'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'judul_tugas' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'project_id' => 'required|exists:projects,project_id',
        'prioritas' => 'required|in:rendah,sedang,tinggi',
        'status' => 'required|in:todo,in_progress,review,completed',
        'tanggal_mulai' => 'nullable|date',
        'deadline' => 'required|date|after_or_equal:tanggal_mulai',
        'assigned_to' => 'nullable|exists:users,id',    
    ]);

    // Map the form fields to database fields
    $taskData = [
        'nama_task' => $validated['judul_tugas'],
        'deskripsi' => $validated['deskripsi'],
        'project_id' => $validated['project_id'],
        'task_priority' => $validated['prioritas'],
        'status' => $validated['status'],
        'deadline' => $validated['deadline'],
        'assigned_to' => $validated['assigned_to'],
    ];

    try {
        Task::create($taskData);
        return redirect()->route('task.index')
            ->with('success', 'Tugas berhasil dibuat!');
    } catch (\Exception $e) {
        return back()->with('error', 'Gagal membuat tugas: ' . $e->getMessage())
            ->withInput();
    }
}
}
