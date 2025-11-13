<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with(['tasks']);
        
        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $query->where('nama_proyek', 'like', '%' . $request->search . '%');
        }
        
        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter berdasarkan klien (menggunakan deskripsi sebagai klien)
        if ($request->filled('client')) {
            $query->where('deskripsi', 'like', '%' . $request->client . '%');
        }
        
        $projects = $query->orderBy('created_at', 'desc')->get();
        
        return view('project.index', compact('projects'));
    }

    public function show($id)
    {
        $project = Project::with(['tasks.comments', 'tasks.timeTracking'])
            ->findOrFail($id);
            
        $tasks = $project->tasks;
        $completedTasks = $tasks->where('status', 'completed')->count();
        $totalTasks = $tasks->count();
        $progressPercentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
        
        return view('project.show', compact('project', 'tasks', 'progressPercentage'));

    }

    public function create()
    {
        $projects = Project::all();
        return view('project.create', compact('projects'));
    }

    public function store(Request $request)
    {
    $validated = $request->validate([
        'nama_proyek' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'tanggal_mulai' => 'nullable|date',
        'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        'status' => 'required|in:pending,in_progress,completed,delayed',
    ]);

    try {
        $project = Project::create($validated);
        
        \Log::info('Project created with ID: ' . $project->id);
        \Log::info('Project created with project_id: ' . $project->project_id);
        
        return redirect()->route('project.index')
            ->with('success', 'Proyek berhasil dibuat!');
            
    } catch (\Exception $e) {
        return back()->with('error', 'Gagal membuat proyek: ' . $e->getMessage())->withInput();
    }
    }
// Controller
public function edit($id)
{
    $project = Project::findOrFail($id);
    return view('project.edit', compact('project'));
}
    public function update (Request $request, $id)
    {
        $validated = $request->validate([
            'nama_proyek' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:pending,in_progress,completed,delayed',
        ]);
    
        $project = Project::findOrFail($id);
        $project->update($validated);
    
        return redirect()->route('project.index')->with('success', 'Proyek berhasil diperbarui!');
    }

}
