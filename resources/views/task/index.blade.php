@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Tugas</h1>
            <p class="text-gray-600">Kelola semua tugas dalam proyek-proyek Anda</p>
        </div>
        <a href="{{route('task.create')}}"class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center">
            <i class="fas fa-plus mr-2"></i> Tugas Baru
        </a>
    </div>

    <!-- Filter -->
    <div class="bg-white p-4 rounded-lg shadow mb-6">
        <form method="GET" action="{{ route('task.index') }}">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cari Tugas</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari tugas..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Proyek</label>
                    <select name="project" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Proyek</option>
                        @foreach($projects as $project)
                        <option value="{{ $project->nama_proyek }}" {{ request('project') == $project->nama_proyek ? 'selected' : '' }}>
                            {{ $project->nama_proyek }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Belum Dimulai</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>Dalam Proses</option>
                        <option value="review" {{ request('status') == 'review' ? 'selected' : '' }}>Review</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prioritas</label>
                    <select name="priority" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Prioritas</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>Tinggi</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Sedang</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Rendah</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Daftar Tugas -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-800">Daftar Tugas</h3>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($tasks as $task)
            <div class="p-6">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $task->task_priority == 'high' ? 'bg-red-100 text-red-800' : 
                                   ($task->task_priority == 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }} mr-2">
                                {{ ucfirst($task->task_priority) }}
                            </span>
                            <span class="text-sm text-gray-500">{{ 'TASK-' . str_pad($task->task_id, 3, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <h4 class="text-lg font-medium text-gray-900 mt-1">{{ $task->nama_task }}</h4>
                        <p class="text-sm text-gray-600 mt-1">{{ $task->deskripsi }}</p>
                        <div class="flex items-center mt-3">
                            <span class="flex items-center text-sm text-gray-500">
                                <i class="fas fa-project-diagram mr-1"></i> {{ $task->project->nama_proyek }}
                            </span>
                            <span class="mx-2 text-gray-300">•</span>
                            <span class="flex items-center text-sm text-gray-500">
                                <i class="fas fa-user-circle mr-1"></i> {{ $task->assigned_to }}
                            </span>
                            <span class="mx-2 text-gray-300">•</span>
                            <span class="flex items-center text-sm text-gray-500">
                                <i class="fas fa-clock mr-1"></i> Deadline: {{ \Carbon\Carbon::parse($task->deadline)->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                    <div class="ml-4 flex-shrink-0">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            {{ $task->status == 'completed' ? 'bg-green-100 text-green-800' : 
                               ($task->status == 'in_progress' ? 'bg-blue-100 text-blue-800' : 
                               ($task->status == 'review' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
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
                <p class="text-lg">Tidak ada tugas ditemukan</p>
                <p class="text-sm">Coba ubah filter pencarian Anda</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection