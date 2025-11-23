@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tim Produksi</h1>
            <p class="text-gray-600">Kelola dan pantau performa tim Anda</p>
        </div>
        @auth
        @if(auth()->user()->role === 'admin')
        <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
            <i class="fas fa-plus mr-2"></i> Tambah Anggota
        </button>
        @endif
        @endauth
    </div>

    <!-- Team Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div class="ml-4">
                    <h2 class="text-gray-600">Total Anggota</h2>
                    <p class="text-2xl font-bold">{{ $stats['total_members'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-gray-100 text-gray-600">
                    <i class="fas fa-tasks text-xl"></i>
                </div>
                <div class="ml-4">
                    <h2 class="text-gray-600">Total Tugas</h2>
                    <p class="text-2xl font-bold">{{ $stats['total_tasks'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
                <div class="ml-4">
                    <h2 class="text-gray-600">Tugas Selesai</h2>
                    <p class="text-2xl font-bold">{{ $stats['completed_tasks'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <div class="ml-4">
                    <h2 class="text-gray-600">Dalam Proses</h2>
                    <p class="text-2xl font-bold">{{ $stats['in_progress_tasks'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Members -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-800">Anggota Tim</h3>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($teamMembers as $member)
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                            <span class="text-indigo-600 font-medium text-lg">{{ strtoupper(substr($member['name'], 0, 1)) }}</span>
                        </div>
                        <div class="ml-4">
                            <h4 class="text-lg font-medium text-gray-800">{{ $member['name'] }}</h4>
                            <p class="text-sm text-gray-600">{{ $member['role'] }}</p>
                            @if($member['divisi'])
                            <p class="text-xs text-gray-500 mt-1">{{ $member['divisi'] }}</p>
                            @endif
                            @if($member['email'])
                            <p class="text-xs text-gray-500">{{ $member['email'] }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="flex items-center space-x-4">
                            <div class="text-center">
                                <p class="text-2xl font-bold text-gray-800">{{ $member['tasks_count'] }}</p>
                                <p class="text-sm text-gray-600">Total Tugas</p>
                            </div>
                            <div class="text-center">
                                <p class="text-2xl font-bold text-green-600">{{ $member['completed_tasks'] }}</p>
                                <p class="text-sm text-gray-600">Selesai</p>
                            </div>
                            <div class="text-center">
                                <p class="text-2xl font-bold text-yellow-600">{{ $member['in_progress_tasks'] }}</p>
                                <p class="text-sm text-gray-600">Proses</p>
                            </div>
                            <div class="text-center">
                                @php
                                    $completionRate = $member['tasks_count'] > 0 ? round(($member['completed_tasks'] / $member['tasks_count']) * 100) : 0;
                                @endphp
                                <p class="text-2xl font-bold text-blue-600">{{ $completionRate }}%</p>
                                <p class="text-sm text-gray-600">Completion</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Progress Bar -->
                <div class="mt-4">
                    @php
                        $completionRate = $member['tasks_count'] > 0 ? round(($member['completed_tasks'] / $member['tasks_count']) * 100) : 0;
                    @endphp
                    <div class="flex justify-between text-sm text-gray-600 mb-1">
                        <span>Progress</span>
                        <span>{{ $completionRate }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $completionRate }}%"></div>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500">
                <i class="fas fa-users text-4xl mb-4"></i>
                <p class="text-lg">Tidak ada anggota tim</p>
                <p class="text-sm">Tambahkan anggota tim untuk memulai</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="mt-6 bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-800">Aktivitas Terbaru</h3>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($recentActivities as $task)
            <div class="p-6">
                <div class="flex items-start">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-4">
                        <i class="fas fa-check text-green-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-gray-800">
                            <span class="font-medium">{{ $task->assigned_to }}</span> 
                            menyelesaikan tugas "<span class="font-medium">{{ $task->nama_task }}</span>"
                            @if($task->project)
                            <span class="text-gray-500">dalam proyek <span class="font-medium">{{ $task->project->nama_proyek }}</span></span>
                            @endif
                        </p>
                        <p class="text-sm text-gray-500 mt-1">{{ $task->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500">
                <i class="fas fa-inbox text-4xl mb-2"></i>
                <p>Tidak ada aktivitas terbaru</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
