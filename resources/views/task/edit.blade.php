@extends('layouts.app')

@section('title', 'Edit Tugas')
@section('subtitle', 'Edit informasi tugas')

@section('content')
<div class="flex-1 overflow-y-auto p-6 bg-gray-50">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-indigo-600">
                            <i class="fas fa-home mr-2"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('task.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 md:ml-2">
                                Daftar Tugas
                            </a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Edit Tugas</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Tugas</h1>
                    <p class="text-gray-600 mt-2">Update informasi tugas</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('task.detail', $task->task_id) }}" 
                       class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg flex items-center transition-colors hover:bg-gray-50">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-check-circle mr-3 text-green-600"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-exclamation-circle mr-3 text-red-600"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6">
                <div class="flex items-center mb-2">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>Terjadi kesalahan:</strong>
                </div>
                <ul class="list-disc list-inside ml-4 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 px-6 py-4 border-b">
                <h2 class="text-lg font-semibold text-indigo-900 flex items-center">
                    <i class="fas fa-tasks mr-2"></i> Informasi Tugas
                </h2>
            </div>

            <form action="{{ route('task.update', $task->task_id) }}" method="POST" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <!-- Judul Tugas -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                    <div class="md:col-span-1">
                        <label for="judul_tugas" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-heading mr-2 text-indigo-600"></i> Judul Tugas *
                        </label>
                    </div>
                    <div class="md:col-span-2">
                        <input type="text" 
                               name="judul_tugas" 
                               id="judul_tugas" 
                               value="{{ old('judul_tugas', $task->nama_task) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                               required>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start border-t border-gray-100 pt-6">
                    <div class="md:col-span-1">
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-align-left mr-2 text-indigo-600"></i> Deskripsi
                        </label>
                    </div>
                    <div class="md:col-span-2">
                        <textarea name="deskripsi" 
                                  id="deskripsi" 
                                  rows="5"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('deskripsi', $task->deskripsi) }}</textarea>
                    </div>
                </div>

                <!-- Proyek -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start border-t border-gray-100 pt-6">
                    <div class="md:col-span-1">
                        <label for="project_id" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-project-diagram mr-2 text-indigo-600"></i> Proyek *
                        </label>
                    </div>
                    <div class="md:col-span-2">
                        <select name="project_id" 
                                id="project_id" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                required>
                            @foreach($projects as $project)
                                <option value="{{ $project->project_id }}" {{ old('project_id', $task->project_id) == $project->project_id ? 'selected' : '' }}>
                                    {{ $project->nama_proyek }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Priority Info -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 border-t border-gray-100 pt-6">
                    <p class="text-sm text-blue-800 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        <span><strong>Catatan:</strong> Prioritas akan diisi otomatis setelah perhitungan CPM PERT dilakukan.</span>
                    </p>
                    @if($task->prioritas)
                    <p class="text-xs text-blue-700 mt-2">
                        Prioritas saat ini: <strong>{{ ucfirst($task->prioritas) }}</strong>
                        @if($task->is_important)
                        <span class="text-green-700">(Important)</span>
                        @endif
                    </p>
                    @endif
                </div>

                <!-- Status -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start border-t border-gray-100 pt-6">
                    <div class="md:col-span-1">
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-tasks mr-2 text-indigo-600"></i> Status *
                        </label>
                    </div>
                    <div class="md:col-span-2">
                        <select name="status" 
                                id="status" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                required>
                            <option value="pending" {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ old('status', $task->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="review" {{ old('status', $task->status) == 'review' ? 'selected' : '' }}>Review</option>
                            <option value="completed" {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                </div>

                <!-- Deadline -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start border-t border-gray-100 pt-6">
                    <div class="md:col-span-1">
                        <label for="deadline" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-calendar-alt mr-2 text-indigo-600"></i> Deadline *
                        </label>
                    </div>
                    <div class="md:col-span-2">
                        <input type="date" 
                               name="deadline" 
                               id="deadline" 
                               value="{{ old('deadline', $task->deadline ? $task->deadline->format('Y-m-d') : '') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                               required>
                    </div>
                </div>

                <!-- Assignee (Admin only - setelah CPM PERT) -->
                @if(Auth::user()->role === 'admin')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start border-t border-gray-100 pt-6">
                    <div class="md:col-span-1">
                        <label for="assigned_to" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-user mr-2 text-indigo-600"></i> Assigned To
                        </label>
                        <p class="text-sm text-gray-500 mt-1">Setelah CPM PERT dihitung</p>
                    </div>
                    <div class="md:col-span-2">
                        <select name="assigned_to" 
                                id="assigned_to" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="">Unassigned</option>
                            @foreach($teamMembers as $member)
                                <option value="{{ $member->nama }}" {{ old('assigned_to', $task->assigned_to) == $member->nama ? 'selected' : '' }}>
                                    {{ $member->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @else
                <!-- Non-admin hanya lihat assigned_to (read-only) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start border-t border-gray-100 pt-6">
                    <div class="md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-user mr-2 text-indigo-600"></i> Assigned To
                        </label>
                    </div>
                    <div class="md:col-span-2">
                        <div class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50">
                            {{ $task->assigned_to ?: 'Belum ditetapkan' }}
                        </div>
                    </div>
                </div>
                @endif

                <!-- Dependencies Info -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 border-t border-gray-100 pt-6">
                    <p class="text-sm text-blue-800 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        <span><strong>Catatan:</strong> Dependencies (Predecessor/Successor) akan diisi otomatis setelah perhitungan CPM PERT dilakukan.</span>
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-between pt-8 border-t border-gray-100">
                    <a href="{{ route('task.detail', $task->task_id) }}" 
                       class="bg-gray-100 text-gray-700 px-6 py-3 rounded-lg flex items-center transition-colors hover:bg-gray-200">
                        <i class="fas fa-arrow-left mr-2"></i> Batal
                    </a>
                    
                    <button type="submit" 
                            class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-3 rounded-lg flex items-center transition-colors hover:from-indigo-700 hover:to-purple-700 shadow-md">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
</script>
@endsection

