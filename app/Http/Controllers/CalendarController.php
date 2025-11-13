<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Project;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index()
    {
        $currentDate = Carbon::now();
        
        // Get tasks for the current month
        $tasks = Task::with('project')
            ->whereYear('deadline', $currentDate->year)
            ->whereMonth('deadline', $currentDate->month)
            ->get();
            
        // Get upcoming tasks (next 7 days)
        $upcomingTasks = Task::with('project')
            ->where('deadline', '>=', $currentDate)
            ->where('deadline', '<=', $currentDate->copy()->addDays(7))
            ->orderBy('deadline')
            ->get();
            
        // Statistics
        $totalTasks = Task::whereYear('deadline', $currentDate->year)
            ->whereMonth('deadline', $currentDate->month)
            ->count();
            
        $completedTasks = Task::whereYear('deadline', $currentDate->year)
            ->whereMonth('deadline', $currentDate->month)
            ->where('status', 'completed')
            ->count();
            
        $inProgressTasks = Task::whereYear('deadline', $currentDate->year)
            ->whereMonth('deadline', $currentDate->month)
            ->where('status', 'in_progress')
            ->count();
            
        $overdueTasks = Task::where('deadline', '<', $currentDate)
            ->where('status', '!=', 'completed')
            ->count();
            
        // Priority statistics
        $highPriorityTasks = Task::whereYear('deadline', $currentDate->year)
            ->whereMonth('deadline', $currentDate->month)
            ->where('task_priority', 'high')
            ->count();
            
        $mediumPriorityTasks = Task::whereYear('deadline', $currentDate->year)
            ->whereMonth('deadline', $currentDate->month)
            ->where('task_priority', 'medium')
            ->count();
            
        $lowPriorityTasks = Task::whereYear('deadline', $currentDate->year)
            ->whereMonth('deadline', $currentDate->month)
            ->where('task_priority', 'low')
            ->count();
        
        return view('calendar.index', compact(
            'tasks',
            'upcomingTasks',
            'totalTasks',
            'completedTasks',
            'inProgressTasks',
            'overdueTasks',
            'highPriorityTasks',
            'mediumPriorityTasks',
            'lowPriorityTasks'
        ));
    }
}