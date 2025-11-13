<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Task;

class TeamController extends Controller
{
    public function index()
    {
        $users = User::all();
        $tasks = Task::with('project')->get();
        
        // Get team members from assigned_to field
        $teamMembers = $tasks->pluck('assigned_to')->unique()->map(function($assignedTo) use ($tasks) {
            return [
                'name' => $assignedTo,
                'role' => $this->extractRole($assignedTo),
                'tasks_count' => $tasks->where('assigned_to', $assignedTo)->count(),
                'completed_tasks' => $tasks->where('assigned_to', $assignedTo)->where('status', 'completed')->count(),
            ];
        });
        
        return view('team.index', compact('teamMembers', 'tasks'));
    }
    
    private function extractRole($assignedTo)
    {
        if (str_contains($assignedTo, 'Editor')) return 'Editor';
        if (str_contains($assignedTo, 'Animator')) return 'Animator';
        if (str_contains($assignedTo, 'Copywriter')) return 'Copywriter';
        return 'Team Member';
    }
}
