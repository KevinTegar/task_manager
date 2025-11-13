@extends('layouts.app')

@section('content')
<!-- Dashboard Content -->
<div class="flex-1 overflow-y-auto p-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="stats-card card p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-project-diagram text-xl"></i>
                </div>
                <div class="ml-4">
                    <h2 class="text-gray-600">Total Proyek</h2>
                    <p class="text-2xl font-bold">{{ $totalProjects }}</p>
                </div>
            </div>
        </div>

        <div class="stats-card completed card p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
                <div class="ml-4">
                    <h2 class="text-gray-600">Proyek Selesai</h2>
                    <p class="text-2xl font-bold">{{ $completedProjects }}</p>
                </div>
            </div>
        </div>

        <div class="stats-card in-progress card p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-spinner text-xl"></i>
                </div>
                <div class="ml-4">
                    <h2 class="text-gray-600">Dalam Proses</h2>
                    <p class="text-2xl font-bold">{{ $inProgressProjects }}</p>
                </div>
            </div>
        </div>

        <div class="stats-card delayed card p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                </div>
                <div class="ml-4">
                    <h2 class="text-gray-600">Terlambat</h2>
                    <p class="text-2xl font-bold">{{ $delayedProjects }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Proyek Terbaru -->
        <div class="card">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-800">Proyek Terbaru</h3>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($recentProjects as $project)
                <div class="p-6">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h4 class="font-medium text-gray-800">{{ $project->nama_proyek }}</h4>
                            <p class="text-sm text-gray-600">Deadline: {{ \Carbon\Carbon::parse($project->tanggal_selesai)->format('d F Y') }}</p>
                        </div>
                        <span class="badge badge-{{ $project->status == 'completed' ? 'success' : ($project->status == 'in_progress' ? 'warning' : 'danger') }}">
                            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                        </span>
                    </div>
                    <div class="mt-4">
                        @php
                            $completedTasks = $project->tasks->where('status', 'completed')->count();
                            $totalTasks = $project->tasks->count();
                            $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
                        @endphp
                        <div class="flex justify-between text-sm text-gray-600 mb-1">
                            <span>Progress</span>
                            <span>{{ $progress }}%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ $progress }}%"></div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-6 text-center text-gray-500">
                    Tidak ada proyek terbaru
                </div>
                @endforelse
            </div>
        </div>

        <!-- Tugas Mendesak -->
        <div class="card">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-800">Tugas Mendesak</h3>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($urgentTasks as $task)
                <div class="task-item {{ $task->task_priority }} p-6">
                    <div class="flex justify-between items-start mb-2">
                        <h4 class="font-medium text-gray-800">{{ $task->nama_task }}</h4>
                        <span class="badge badge-{{ $task->task_priority == 'high' ? 'danger' : ($task->task_priority == 'medium' ? 'warning' : 'success') }}">
                            {{ ucfirst($task->task_priority) }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mb-3">Deadline: {{ \Carbon\Carbon::parse($task->deadline)->diffForHumans() }}</p>
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-user-circle mr-2"></i>
                        <span>Ditetapkan kepada: {{ $task->assigned_to }}</span>
                    </div>
                </div>
                @empty
                <div class="p-6 text-center text-gray-500">
                    Tidak ada tugas mendesak
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Grafik dan Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="card">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-800">Progress Proyek</h3>
            </div>
            <div class="p-6">
                <canvas id="projectProgressChart" height="250"></canvas>
            </div>
        </div>

        <div class="card">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-800">Distribusi Tugas</h3>
            </div>
            <div class="p-6">
                <canvas id="taskDistributionChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <!-- Aktivitas Terbaru -->
    <div class="card">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-800">Aktivitas Terbaru</h3>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($recentActivities as $activity)
            <div class="p-6">
                <div class="flex items-start">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                        <i class="fas fa-comment text-blue-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-gray-800">
                            <span class="font-medium">{{ $activity->user->name ?? 'User' }}</span> 
                            {{ $activity->content }}
                        </p>
                        <p class="text-sm text-gray-500">{{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500">
                Tidak ada aktivitas terbaru
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Project Progress Chart
        const progressCtx = document.getElementById('projectProgressChart').getContext('2d');
        const progressChart = new Chart(progressCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($recentProjects->pluck('nama_proyek')) !!},
                datasets: [{
                    label: 'Progress (%)',
                    data: {!! json_encode($recentProjects->map(function($project) {
                        $completedTasks = $project->tasks->where('status', 'completed')->count();
                        $totalTasks = $project->tasks->count();
                        return $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
                    })) !!},
                    backgroundColor: [
                        'rgba(67, 97, 238, 0.7)',
                        'rgba(245, 158, 11, 0.7)',
                        'rgba(239, 68, 68, 0.7)',
                        'rgba(16, 185, 129, 0.7)',
                        'rgba(139, 92, 246, 0.7)'
                    ],
                    borderColor: [
                        'rgb(67, 97, 238)',
                        'rgb(245, 158, 11)',
                        'rgb(239, 68, 68)',
                        'rgb(16, 185, 129)',
                        'rgb(139, 92, 246)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    }
                }
            }
        });
        
        // Task Distribution Chart
        const taskCtx = document.getElementById('taskDistributionChart').getContext('2d');
        const taskChart = new Chart(taskCtx, {
            type: 'doughnut',
            data: {
                labels: ['Selesai', 'Dalam Proses', 'Belum Dimulai', 'Terlambat'],
                datasets: [{
                    data: [
                        {{ $completedTasks }},
                        {{ $inProgressTasks }},
                        {{ $pendingTasks }},
                        {{ $delayedProjects }}
                    ],
                    backgroundColor: [
                        'rgb(16, 185, 129)',
                        'rgb(67, 97, 238)',
                        'rgb(156, 163, 175)',
                        'rgb(239, 68, 68)'
                    ],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right',
                    }
                }
            }
        });
    });
</script>
@endsection