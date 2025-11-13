@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Laporan & Analisis</h1>
            <p class="text-gray-600">Analisis performa dan progress proyek-proyek Anda</p>
        </div>
        <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center">
            <i class="fas fa-download mr-2"></i> Export Laporan
        </button>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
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

        <div class="bg-white rounded-lg shadow p-6">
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

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-tasks text-xl"></i>
                </div>
                <div class="ml-4">
                    <h2 class="text-gray-600">Total Tugas</h2>
                    <p class="text-2xl font-bold">{{ $totalTasks }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <div class="ml-4">
                    <h2 class="text-gray-600">Dalam Proses</h2>
                    <p class="text-2xl font-bold">{{ $inProgressTasks }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-800 mb-4">Status Proyek</h3>
            <canvas id="projectStatusChart" height="250"></canvas>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-800 mb-4">Status Tugas</h3>
            <canvas id="taskStatusChart" height="250"></canvas>
        </div>
    </div>

    <!-- Team Performance -->
    <div class="bg-white rounded-lg shadow mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-800">Performa Tim</h3>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Anggota</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Tugas</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Selesai</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Progress</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($teamPerformance as $performance)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                                        <span class="text-indigo-600 font-medium text-sm">{{ substr($performance->assigned_to, 0, 1) }}</span>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $performance->assigned_to }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $performance->total_tasks }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $performance->completed_tasks }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $progress = $performance->total_tasks > 0 ? round(($performance->completed_tasks / $performance->total_tasks) * 100) : 0;
                                @endphp
                                <div class="flex items-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $progress }}%"></div>
                                    </div>
                                    <span class="text-sm text-gray-900">{{ $progress }}%</span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                Tidak ada data performa tim
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Projects -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-800">Proyek Terbaru</h3>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($recentProjects as $project)
            <div class="p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h4 class="text-lg font-medium text-gray-900">{{ $project->nama_proyek }}</h4>
                        <p class="text-sm text-gray-600">{{ $project->deskripsi }}</p>
                        <p class="text-sm text-gray-500 mt-1">Deadline: {{ \Carbon\Carbon::parse($project->tanggal_selesai)->format('d M Y') }}</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                        {{ $project->status == 'completed' ? 'bg-green-100 text-green-800' : 
                           ($project->status == 'in_progress' ? 'bg-blue-100 text-blue-800' : 
                           ($project->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                    </span>
                </div>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500">
                Tidak ada proyek terbaru
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Project Status Chart
        const projectCtx = document.getElementById('projectStatusChart').getContext('2d');
        const projectChart = new Chart(projectCtx, {
            type: 'doughnut',
            data: {
                labels: ['Selesai', 'Dalam Proses', 'Tertunda', 'Terlambat'],
                datasets: [{
                    data: [
                        {{ $completedProjects }},
                        {{ $inProgressProjects }},
                        {{ $totalProjects - $completedProjects - $inProgressProjects - $delayedProjects }},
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
                        position: 'bottom',
                    }
                }
            }
        });
        
        // Task Status Chart
        const taskCtx = document.getElementById('taskStatusChart').getContext('2d');
        const taskChart = new Chart(taskCtx, {
            type: 'doughnut',
            data: {
                labels: ['Selesai', 'Dalam Proses', 'Belum Dimulai', 'Review'],
                datasets: [{
                    data: [
                        {{ $completedTasks }},
                        {{ $inProgressTasks }},
                        {{ $pendingTasks }},
                        {{ $totalTasks - $completedTasks - $inProgressTasks - $pendingTasks }}
                    ],
                    backgroundColor: [
                        'rgb(16, 185, 129)',
                        'rgb(67, 97, 238)',
                        'rgb(156, 163, 175)',
                        'rgb(245, 158, 11)'
                    ],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    });
</script>
@endsection
