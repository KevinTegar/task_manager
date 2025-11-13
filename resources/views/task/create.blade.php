@extends('layouts.app')

@section('title', 'Buat Tugas Baru')
@section('subtitle', 'Tambahkan tugas baru ke dalam proyek')

@section('content')
<div class="flex-1 overflow-y-auto p-6 bg-gray-50">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-indigo-600">
                            <i class="fas fa-home mr-2"></i>
                            Dashboard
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
                            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">
                                Buat Tugas Baru
                            </span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Buat Tugas Baru</h1>
                    <p class="text-gray-600 mt-2">Tambahkan tugas baru untuk melacak pekerjaan tim Anda</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('task.index') }}" 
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
                    <i class="fas fa-tasks mr-2"></i>
                    Informasi Tugas
                </h2>
            </div>

            <form action="{{ route('task.store') }}" method="POST" class="p-6 space-y-6">
                @csrf

                <!-- Judul Tugas -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                    <div class="md:col-span-1">
                        <label for="judul_tugas" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-heading mr-2 text-indigo-600"></i>
                            Judul Tugas *
                        </label>
                        <p class="text-sm text-gray-500 mt-1">Berikan judul yang jelas dan deskriptif</p>
                    </div>
                    <div class="md:col-span-2">
                        <input type="text" 
                               name="judul_tugas" 
                               id="judul_tugas" 
                               value="{{ old('judul_tugas') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors @error('judul_tugas') border-red-500 @enderror"
                               placeholder="Contoh: Editing Video Scene 1 - Toyota Commercial"
                               required
                               autofocus>
                        @error('judul_tugas')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start border-t border-gray-100 pt-6">
                    <div class="md:col-span-1">
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-align-left mr-2 text-indigo-600"></i>
                            Deskripsi Tugas
                        </label>
                        <p class="text-sm text-gray-500 mt-1">Jelaskan detail dan requirement tugas</p>
                    </div>
                    <div class="md:col-span-2">
                        <textarea name="deskripsi" 
                                  id="deskripsi" 
                                  rows="5"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors @error('deskripsi') border-red-500 @enderror"
                                  placeholder="Deskripsikan tugas, requirement teknis, dan hasil yang diharapkan...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Proyek -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start border-t border-gray-100 pt-6">
                    <div class="md:col-span-1">
                        <label for="project_id" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-project-diagram mr-2 text-indigo-600"></i>
                            Proyek *
                        </label>
                        <p class="text-sm text-gray-500 mt-1">Pilih proyek yang terkait</p>
                    </div>
                    <div class="md:col-span-2">
                        <select name="project_id" 
                                id="project_id" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors @error('project_id') border-red-500 @enderror"
                                required>
                            <option value="">Pilih Proyek...</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->project_id }}" {{ old('project_id') == $project->project_id ? 'selected' : '' }}>
                                    {{ $project->nama_proyek }} - {{ ucfirst($project->status) }}
                                </option>
                            @endforeach
                        </select>
                        @error('project_id')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Prioritas -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start border-t border-gray-100 pt-6">
                    <div class="md:col-span-1">
                        <label for="prioritas" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2 text-indigo-600"></i>
                            Prioritas *
                        </label>
                        <p class="text-sm text-gray-500 mt-1">Tentukan tingkat urgensi tugas</p>
                    </div>
                    <div class="md:col-span-2">
                        <select name="prioritas" 
                                id="prioritas" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors @error('prioritas') border-red-500 @enderror"
                                required>
                            <option value="rendah" {{ old('prioritas') == 'rendah' ? 'selected' : '' }}>
                                <span class="flex items-center">
                                    <span class="w-3 h-3 bg-green-400 rounded-full mr-2"></span>
                                    Rendah
                                </span>
                            </option>
                            <option value="sedang" {{ old('prioritas') == 'sedang' ? 'selected' : '' }}>
                                <span class="flex items-center">
                                    <span class="w-3 h-3 bg-yellow-400 rounded-full mr-2"></span>
                                    Sedang
                                </span>
                            </option>
                            <option value="tinggi" {{ old('prioritas') == 'tinggi' ? 'selected' : '' }}>
                                <span class="flex items-center">
                                    <span class="w-3 h-3 bg-red-400 rounded-full mr-2"></span>
                                    Tinggi
                                </span>
                            </option>
                        </select>
                        @error('prioritas')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Status -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start border-t border-gray-100 pt-6">
                    <div class="md:col-span-1">
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-tasks mr-2 text-indigo-600"></i>
                            Status *
                        </label>
                        <p class="text-sm text-gray-500 mt-1">Pilih status awal tugas</p>
                    </div>
                    <div class="md:col-span-2">
                        <select name="status" 
                                id="status" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors @error('status') border-red-500 @enderror"
                                required>
                            <option value="todo" {{ old('status') == 'todo' ? 'selected' : '' }}>
                                <span class="flex items-center">
                                    <span class="w-3 h-3 bg-gray-400 rounded-full mr-2"></span>
                                    To Do
                                </span>
                            </option>
                            <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>
                                <span class="flex items-center">
                                    <span class="w-3 h-3 bg-blue-400 rounded-full mr-2"></span>
                                    In Progress
                                </span>
                            </option>
                            <option value="review" {{ old('status') == 'review' ? 'selected' : '' }}>
                                <span class="flex items-center">
                                    <span class="w-3 h-3 bg-purple-400 rounded-full mr-2"></span>
                                    Review
                                </span>
                            </option>
                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>
                                <span class="flex items-center">
                                    <span class="w-3 h-3 bg-green-400 rounded-full mr-2"></span>
                                    Completed
                                </span>
                            </option>
                        </select>
                        @error('status')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Tanggal -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start border-t border-gray-100 pt-6">
                    <div class="md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-calendar-alt mr-2 text-indigo-600"></i>
                            Timeline Tugas
                        </label>
                        <p class="text-sm text-gray-500 mt-1">Tentukan deadline tugas</p>
                    </div>
                    <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                            <input type="date" 
                                   name="tanggal_mulai" 
                                   id="tanggal_mulai" 
                                   value="{{ old('tanggal_mulai') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors @error('tanggal_mulai') border-red-500 @enderror">
                            @error('tanggal_mulai')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="deadline" class="block text-sm font-medium text-gray-700 mb-2">Deadline *</label>
                            <input type="date" 
                                   name="deadline" 
                                   id="deadline" 
                                   value="{{ old('deadline') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors @error('deadline') border-red-500 @enderror"
                                   required>
                            @error('deadline')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Assignee -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start border-t border-gray-100 pt-6">
                    <div class="md:col-span-1">
                        <label for="assigned_to" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-user mr-2 text-indigo-600"></i>
                            Ditugaskan Kepada
                        </label>
                        <p class="text-sm text-gray-500 mt-1">Pilih anggota tim yang bertanggung jawab</p>
                    </div>
                    <div class="md:col-span-2">
                        <select name="assigned_to" 
                                id="assigned_to" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors @error('assigned_to') border-red-500 @enderror">
                            <option value="">Pilih Anggota Tim...</option>
                            @foreach($teamMembers as $member)
                                <option value="{{ $member->id }}" {{ old('assigned_to') == $member->id ? 'selected' : '' }}>
                                    {{ $member->nama }} - {{ $member->jabatan }}
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_to')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-between pt-8 border-t border-gray-100">
                    <a href="{{ route('task.index') }}" 
                       class="bg-gray-100 text-gray-700 px-6 py-3 rounded-lg flex items-center transition-colors hover:bg-gray-200">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
                    </a>
                    
                    <button type="submit" 
                            class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-3 rounded-lg flex items-center transition-colors hover:from-indigo-700 hover:to-purple-700 shadow-md">
                        <i class="fas fa-plus-circle mr-2"></i> Buat Tugas
                    </button>
                </div>
            </form>
        </div>

        <!-- Quick Tips -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-6">
            <h3 class="text-lg font-semibold text-blue-900 mb-3 flex items-center">
                <i class="fas fa-lightbulb mr-2 text-blue-600"></i>
                Tips Membuat Tugas yang Efektif
            </h3>
            <ul class="space-y-2 text-blue-800">
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-blue-600 mt-1 mr-2"></i>
                    <span>Gunakan judul yang spesifik dan jelas</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-blue-600 mt-1 mr-2"></i>
                    <span>Berikan deskripsi detail untuk menghindari misinterpretasi</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-blue-600 mt-1 mr-2"></i>
                    <span>Tetapkan deadline yang realistis</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-blue-600 mt-1 mr-2"></i>
                    <span>Pilih prioritas sesuai urgensi tugas</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-blue-600 mt-1 mr-2"></i>
                    <span>Assign ke orang yang tepat dengan skill yang sesuai</span>
                </li>
            </ul>
        </div>
    </div>
</div>

<style>
    /* Custom styling untuk select options dengan warna */
    select option {
        padding: 8px;
        margin: 4px 0;
    }
    
    /* Hover effects */
    .hover\:from-indigo-700:hover {
        --tw-gradient-from: #4338ca;
        --tw-gradient-to: rgba(67, 56, 202, 0);
        --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to);
    }
    
    .hover\:to-purple-700:hover {
        --tw-gradient-to: #7c3aed;
    }
    
    /* Smooth transitions */
    .transition-colors {
        transition: all 0.2s ease-in-out;
    }
    
    /* Focus styles */
    .focus\:ring-2:focus {
        --tw-ring-offset-shadow: var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);
        --tw-ring-shadow: var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);
        box-shadow: var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000);
    }
</style>

<script>
    // Auto-set tanggal minimal untuk deadline
    document.getElementById('tanggal_mulai').addEventListener('change', function() {
        const startDate = this.value;
        const deadlineInput = document.getElementById('deadline');
        
        if (startDate) {
            deadlineInput.min = startDate;
            if (!deadlineInput.value || deadlineInput.value < startDate) {
                deadlineInput.value = startDate;
            }
        }
    });

    // Inisialisasi date inputs
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('tanggal_mulai').min = today;
        document.getElementById('deadline').min = today;
    });
</script>
@endsection