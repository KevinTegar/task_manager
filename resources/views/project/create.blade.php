@extends('layouts.app')

@section('title', 'Tambah Proyek Baru')
@section('subtitle', 'Buat proyek produksi visual baru untuk tim Anda')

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
                            <a href="{{ route('project.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 md:ml-2">
                                Proyek
                            </a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">
                                Tambah Baru
                            </span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Tambah Proyek Baru</h1>
                    <p class="text-gray-600 mt-2">Isi formulir di bawah untuk membuat proyek produksi visual baru</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('project.index') }}" 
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
                    <i class="fas fa-plus-circle mr-2"></i>
                    Informasi Proyek
                </h2>
            </div>

            <form action="{{ route('project.store') }}" method="POST" class="p-6 space-y-6">
                @csrf

                <!-- Nama Proyek -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                    <div class="md:col-span-1">
                        <label for="nama_proyek" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-heading mr-2 text-indigo-600"></i>
                            Nama Proyek *
                        </label>
                        <p class="text-sm text-gray-500 mt-1">Nama yang jelas dan deskriptif untuk proyek Anda</p>
                    </div>
                    <div class="md:col-span-2">
                        <input type="text" 
                               name="nama_proyek" 
                               id="nama_proyek" 
                               value="{{ old('nama_proyek') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors @error('nama_proyek') border-red-500 @enderror"
                               placeholder="Contoh: Produksi Video Company Profile PT. XYZ"
                               required
                               autofocus>
                        @error('nama_proyek')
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
                            Deskripsi Proyek
                        </label>
                        <p class="text-sm text-gray-500 mt-1">Jelaskan detail dan tujuan proyek</p>
                    </div>
                    <div class="md:col-span-2">
                        <textarea name="deskripsi" 
                                  id="deskripsi" 
                                  rows="5"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors @error('deskripsi') border-red-500 @enderror"
                                  placeholder="Deskripsikan proyek, tujuan, dan hasil yang diharapkan...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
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
                            Timeline Proyek
                        </label>
                        <p class="text-sm text-gray-500 mt-1">Tentukan jadwal proyek</p>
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
                            <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                            <input type="date" 
                                   name="tanggal_selesai" 
                                   id="tanggal_selesai" 
                                   value="{{ old('tanggal_selesai') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors @error('tanggal_selesai') border-red-500 @enderror">
                            @error('tanggal_selesai')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start border-t border-gray-100 pt-6">
                    <div class="md:col-span-1">
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-tasks mr-2 text-indigo-600"></i>
                            Status Proyek
                        </label>
                        <p class="text-sm text-gray-500 mt-1">Pilih status awal proyek</p>
                    </div>
                    <div class="md:col-span-2">
                        <select name="status" 
                                id="status" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors @error('status') border-red-500 @enderror">
                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>
                                <span class="flex items-center">
                                    <span class="w-3 h-3 bg-yellow-400 rounded-full mr-2"></span>
                                    Pending
                                </span>
                            </option>
                            <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>
                                <span class="flex items-center">
                                    <span class="w-3 h-3 bg-blue-400 rounded-full mr-2"></span>
                                    In Progress
                                </span>
                            </option>
                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>
                                <span class="flex items-center">
                                    <span class="w-3 h-3 bg-green-400 rounded-full mr-2"></span>
                                    Completed
                                </span>
                            </option>
                            <option value="delayed" {{ old('status') == 'delayed' ? 'selected' : '' }}>
                                <span class="flex items-center">
                                    <span class="w-3 h-3 bg-red-400 rounded-full mr-2"></span>
                                    Delayed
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

                <!-- Action Buttons -->
                <div class="flex items-center justify-between pt-8 border-t border-gray-100">
                    <a href="{{ route('project.index') }}" 
                       class="bg-gray-100 text-gray-700 px-6 py-3 rounded-lg flex items-center transition-colors hover:bg-gray-200">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
                    </a>
                    
                    <button type="submit" 
                            class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-3 rounded-lg flex items-center transition-colors hover:from-indigo-700 hover:to-purple-700 shadow-md">
                        <i class="fas fa-plus-circle mr-2"></i> Buat Proyek
                    </button>
                </div>
            </form>
        </div>

        <!-- Quick Tips -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-6">
            <h3 class="text-lg font-semibold text-blue-900 mb-3 flex items-center">
                <i class="fas fa-lightbulb mr-2 text-blue-600"></i>
                Tips Membuat Proyek
            </h3>
            <ul class="space-y-2 text-blue-800">
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-blue-600 mt-1 mr-2"></i>
                    <span>Gunakan nama proyek yang jelas dan mudah dikenali</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-blue-600 mt-1 mr-2"></i>
                    <span>Deskripsi yang detail membantu tim memahami tujuan proyek</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-blue-600 mt-1 mr-2"></i>
                    <span>Perkirakan timeline yang realistis untuk penyelesaian proyek</span>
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

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
    // Auto-set tanggal selesai minimal sama dengan tanggal mulai
    document.getElementById('tanggal_mulai').addEventListener('change', function() {
        const startDate = this.value;
        const endDateInput = document.getElementById('tanggal_selesai');
        
        if (startDate && (!endDateInput.value || endDateInput.value < startDate)) {
            endDateInput.value = startDate;
            endDateInput.min = startDate;
        }
    });
</script>
@endsection