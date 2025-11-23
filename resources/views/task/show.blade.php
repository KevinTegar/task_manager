@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ $task->nama_task }}</h1>
            <p class="text-gray-600">{{ $task->project->nama_proyek }}</p>
        </div>
        <div class="flex space-x-2">
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-edit mr-2"></i> Edit Tugas
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Task Details -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-medium text-gray-800 mb-4">Detail Tugas</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600">Deskripsi</p>
                        <p class="text-gray-800">{{ $task->deskripsi }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $task->status == 'completed' ? 'bg-green-100 text-green-800' : 
                                   ($task->status == 'in_progress' ? 'bg-blue-100 text-blue-800' : 
                                   ($task->status == 'review' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Prioritas</p>
                            @if($task->is_important && $task->prioritas)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $task->prioritas == 'tinggi' ? 'bg-red-100 text-red-800' : 
                                   ($task->prioritas == 'sedang' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                {{ ucfirst($task->prioritas) }}
                            </span>
                            @endif
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Ditetapkan Kepada</p>
                            <p class="text-gray-800">{{ $task->assigned_to }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Deadline</p>
                            <p class="text-gray-800">{{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}</p>
                        </div>
                    </div>
                    
                    <!-- Progress Bar -->
                    <div class="mt-6">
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
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-blue-600 h-3 rounded-full" style="width: {{ $progress }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comments -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-800 mb-4">Komentar</h3>
                <div class="space-y-4">
                    @forelse($task->comments as $comment)
                    <div class="border-l-4 border-indigo-500 pl-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ $comment->user->name ?? 'User' }}</p>
                                <p class="text-gray-600 mt-1">{{ $comment->content }}</p>
                            </div>
                            <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-gray-500 py-4">
                        Tidak ada komentar
                    </div>
                    @endforelse
                </div>
                
                <!-- Add Comment -->
                <div class="mt-6">
                    <form>
                        <div class="mb-4">
                            <textarea rows="3" placeholder="Tulis komentar..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                        </div>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
                            Tambah Komentar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div>
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-medium text-gray-800 mb-4">Informasi Proyek</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Nama Proyek</p>
                        <p class="font-medium text-gray-800">{{ $task->project->nama_proyek }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status Proyek</p>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            {{ $task->project->status == 'completed' ? 'bg-green-100 text-green-800' : 
                               ($task->project->status == 'in_progress' ? 'bg-blue-100 text-blue-800' : 
                               ($task->project->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                            {{ ucfirst(str_replace('_', ' ', $task->project->status)) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Deadline Proyek</p>
                        <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($task->project->tanggal_selesai)->format('d M Y') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-800 mb-4">Aktivitas</h3>
                <div class="space-y-3">
                    <div class="flex items-center text-sm text-gray-600">
                        <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                        <span>Tugas dibuat</span>
                        <span class="ml-auto text-xs">{{ $task->created_at->diffForHumans() }}</span>
                    </div>
                    @if($task->status != 'pending')
                    <div class="flex items-center text-sm text-gray-600">
                        <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
                        <span>Tugas dimulai</span>
                        <span class="ml-auto text-xs">{{ $task->updated_at->diffForHumans() }}</span>
                    </div>
                    @endif
                    @if($task->status == 'completed')
                    <div class="flex items-center text-sm text-gray-600">
                        <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
                        <span>Tugas selesai</span>
                        <span class="ml-auto text-xs">{{ $task->updated_at->diffForHumans() }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
