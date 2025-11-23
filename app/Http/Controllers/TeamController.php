<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Task;

class TeamController extends Controller
{
    public function index()
    {
        // Ambil semua user yang bukan client (staff, admin, teamleader)
        $teamMembers = User::whereIn('role', ['admin', 'staff', 'teamleader'])
            ->orderBy('nama')
            ->get()
            ->map(function ($user) {
                // Hitung tasks berdasarkan nama user (karena assigned_to adalah string)
                $tasks = Task::where('assigned_to', $user->nama)->get();
                
                return [
                    'id' => $user->id,
                    'name' => $user->nama,
                    'email' => $user->email,
                    'role' => $this->formatRole($user->role),
                    'divisi' => $user->divisi,
                    'tasks_count' => $tasks->count(),
                    'completed_tasks' => $tasks->where('status', 'completed')->count(),
                    'in_progress_tasks' => $tasks->where('status', 'in_progress')->count(),
                    'pending_tasks' => $tasks->where('status', 'pending')->count(),
                    'review_tasks' => $tasks->where('status', 'review')->count(),
                ];
            });
        
        // Ambil semua tasks untuk statistik global
        $allTasks = Task::with('project')->get();
        
        // Statistik global
        $stats = [
            'total_members' => $teamMembers->count(),
            'total_tasks' => $allTasks->count(),
            'completed_tasks' => $allTasks->where('status', 'completed')->count(),
            'in_progress_tasks' => $allTasks->where('status', 'in_progress')->count(),
            'pending_tasks' => $allTasks->where('status', 'pending')->count(),
            'review_tasks' => $allTasks->where('status', 'review')->count(),
        ];
        
        // Aktivitas terbaru (tasks yang baru diselesaikan)
        $recentActivities = Task::where('status', 'completed')
            ->whereNotNull('assigned_to')
            ->with('project')
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();
        
        return view('team.index', compact('teamMembers', 'stats', 'recentActivities'));
    }
    
    private function formatRole($role)
    {
        $roleNames = [
            'admin' => 'Administrator',
            'staff' => 'Staff',
            'teamleader' => 'Team Leader',
            'client' => 'Client',
        ];
        
        return $roleNames[$role] ?? ucfirst($role);
    }
}
