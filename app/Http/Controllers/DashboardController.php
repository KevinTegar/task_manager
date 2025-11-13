<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\Comment;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Statistik proyek
        $totalProjects = Project::count();
        $completedProjects = Project::where('status', 'completed')->count();
        $inProgressProjects = Project::where('status', 'in_progress')->count();
        $delayedProjects = Project::where('status', 'delayed')->count();
        
        // Statistik tugas
        $totalTasks = Task::count();
        $completedTasks = Task::where('status', 'completed')->count();
        $inProgressTasks = Task::where('status', 'in_progress')->count();
        $pendingTasks = Task::where('status', 'pending')->count();
        
        // Proyek terbaru
        $recentProjects = Project::with('tasks')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();
            
        // Tugas mendesak
        $urgentTasks = Task::with('project')
            ->where('deadline', '<=', now()->addDays(3))
            ->where('status', '!=', 'completed')
            ->orderBy('deadline', 'asc')
            ->take(3)
            ->get();
            
        // Aktivitas terbaru (komentar)
        $recentActivities = Comment::with(['task.project', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();
            
        // Data untuk chart
        $projectProgress = Project::select('nama_proyek', 'status')
            ->get()
            ->groupBy('status')
            ->map(function($projects) {
                return $projects->count();
            });
            
        $taskDistribution = Task::select('status')
            ->get()
            ->groupBy('status')
            ->map(function($tasks) {
                return $tasks->count();
            });

        return view('dashboard', compact(
            'user',
            'totalProjects',
            'completedProjects', 
            'inProgressProjects',
            'delayedProjects',
            'totalTasks',
            'completedTasks',
            'inProgressTasks',
            'pendingTasks',
            'recentProjects',
            'urgentTasks',
            'recentActivities',
            'projectProgress',
            'taskDistribution'
        ));
    }
}
