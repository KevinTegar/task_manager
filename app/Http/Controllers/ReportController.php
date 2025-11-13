<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        // Project statistics
        $totalProjects = Project::count();
        $completedProjects = Project::where('status', 'completed')->count();
        $inProgressProjects = Project::where('status', 'in_progress')->count();
        $delayedProjects = Project::where('status', 'delayed')->count();
        
        // Task statistics
        $totalTasks = Task::count();
        $completedTasks = Task::where('status', 'completed')->count();
        $inProgressTasks = Task::where('status', 'in_progress')->count();
        $pendingTasks = Task::where('status', 'pending')->count();
        
        // Monthly progress
        $monthlyProgress = Project::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->get();
            
        // Team performance with user data
        $teamPerformance = Task::selectRaw('assigned_to, COUNT(*) as total_tasks, SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed_tasks')
            ->with(['user' => function($query) {
                $query->select('id', 'name', 'position');
            }])
            ->groupBy('assigned_to')
            ->get();
            
        // Recent activities
        $recentProjects = Project::orderBy('created_at', 'desc')->take(5)->get();
        
        return view('report.index', compact(
            'totalProjects',
            'completedProjects',
            'inProgressProjects', 
            'delayedProjects',
            'totalTasks',
            'completedTasks',
            'inProgressTasks',
            'pendingTasks',
            'monthlyProgress',
            'teamPerformance',
            'recentProjects'
        ));
    }
}