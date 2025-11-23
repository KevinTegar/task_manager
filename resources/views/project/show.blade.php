@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ $project->nama_proyek }}</h1>
            <p class="text-gray-600">{{ $project->deskripsi }}</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{route('project.edit',  $project->project_id)}}"class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-edit mr-2"></i> Edit Proyek
            </a>
        </div>
        
    </div>

    <!-- Project Info -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-800 mb-4">Informasi Proyek</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <p class="font-medium text-gray-800">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Mulai</p>
                        <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($project->tanggal_mulai)->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Deadline</p>
                        <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($project->tanggal_selesai)->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Progress</p>
                        <p class="font-medium text-gray-800">{{ $progressPercentage }}%</p>
                    </div>
                </div>
                
                <!-- Progress Bar -->
                <div class="mt-6">
                    <div class="flex justify-between text-sm text-gray-600 mb-1">
                        <span>Progress Keseluruhan</span>
                        <span>{{ $progressPercentage }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-blue-600 h-3 rounded-full" style="width: {{ $progressPercentage }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-800 mb-4">Statistik</h3>
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Tugas</span>
                        <span class="font-medium">{{ $tasks->count() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tugas Selesai</span>
                        <span class="font-medium text-green-600">{{ $tasks->where('status', 'completed')->count() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Dalam Proses</span>
                        <span class="font-medium text-blue-600">{{ $tasks->where('status', 'in_progress')->count() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Belum Dimulai</span>
                        <span class="font-medium text-gray-600">{{ $tasks->where('status', 'pending')->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tasks -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-800">Daftar Tugas</h3>
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('task.create', ['project_id' => $project->project_id]) }}" 
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-plus mr-2"></i> Tambah Tugas
            </a>
            @endif
        </div>
        
        <div class="divide-y divide-gray-200">
            @forelse($tasks as $task)
            <div class="p-6">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center mb-2">
                            @if($task->is_important && $task->prioritas)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $task->prioritas == 'tinggi' ? 'bg-red-100 text-red-800' : 
                                   ($task->prioritas == 'sedang' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }} mr-2">
                                {{ ucfirst($task->prioritas) }}
                            </span>
                            @endif
                            <span class="text-sm text-gray-500">{{ 'TASK-' . str_pad($task->task_id, 3, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <h4 class="text-lg font-medium text-gray-900">{{ $task->nama_task }}</h4>
                        <p class="text-sm text-gray-600 mt-1">{{ $task->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                        <div class="flex items-center mt-3 text-sm text-gray-500">
                            <span class="flex items-center">
                                <i class="fas fa-user-circle mr-1"></i> {{ $task->assigned_to ?: 'Belum ditetapkan' }}
                            </span>
                            <span class="mx-2">•</span>
                            <span class="flex items-center">
                                <i class="fas fa-clock mr-1"></i> {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                            </span>
                        </div>
                    </div>
                    <div class="ml-4 flex-shrink-0 flex flex-col items-end space-y-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            {{ $task->status == 'completed' ? 'bg-green-100 text-green-800' : 
                               ($task->status == 'in_progress' ? 'bg-blue-100 text-blue-800' : 
                               ($task->status == 'review' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) }}">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                        <a href="{{ route('task.detail', $task->task_id) }}" 
                           class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center transition-colors">
                            Lihat Detail <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                <div class="mt-4">
                    @php
                        $progress = 0;
                        if ($task->status == 'completed') {
                            $progress = 100;
                        } elseif ($task->status == 'in_progress') {
                            $progress = 75;
                        } elseif ($task->status == 'review') {
                            $progress = 100;
                        } elseif ($task->status == 'pending') {
                            $progress = 0;
                        }
                    @endphp
                    <div class="flex justify-between text-sm text-gray-600 mb-1">
                        <span>Progress</span>
                        <span>{{ $progress }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $progress }}%"></div>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500">
                <i class="fas fa-tasks text-4xl mb-4"></i>
                <p class="text-lg">Tidak ada tugas dalam proyek ini</p>
                <p class="text-sm">Tambahkan tugas untuk memulai</p>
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
                labels: ['Pra-Produksi', 'Produksi', 'Pasca-Produksi'],
                datasets: [{
                    label: 'Progress (%)',
                    data: [100, 65, 0],
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.7)',
                        'rgba(59, 130, 246, 0.7)',
                        'rgba(156, 163, 175, 0.7)'
                    ],
                    borderColor: [
                        'rgb(16, 185, 129)',
                        'rgb(59, 130, 246)',
                        'rgb(156, 163, 175)'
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
        
        // Task Status Chart
        const taskCtx = document.getElementById('taskStatusChart').getContext('2d');
        const taskChart = new Chart(taskCtx, {
            type: 'doughnut',
            data: {
                labels: ['Selesai', 'Dalam Proses', 'Belum Dimulai', 'Terlambat'],
                datasets: [{
                    data: [8, 5, 3, 2],
                    backgroundColor: [
                        'rgb(16, 185, 129)',
                        'rgb(59, 130, 246)',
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