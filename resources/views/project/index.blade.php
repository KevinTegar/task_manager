@extends('layouts.app')

@section('title', 'Manajemen Proyek')
@section('subtitle', 'Kelola semua proyek produksi visual Anda di satu tempat')

@section('content')
<div class="flex-1 overflow-y-auto p-6 bg-gray-50">
    <!-- Header Section -->
    <div class="mb-6">
        <nav class="flex mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-indigo-600">
                        <i class="fas fa-home mr-2"></i>
                        Dashboard
                    </a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Proyek</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Manajemen Proyek</h1>
                <p class="text-gray-600 mt-2">Kelola semua proyek produksi visual Anda di satu tempat</p>
            </div>
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('project.create') }}" 
               class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-6 py-3 rounded-lg flex items-center transition-colors shadow-md">
                <i class="fas fa-plus-circle mr-2"></i> Proyek Baru
            </a>
            @endif
        </div>
    </div>

    <!-- Filter dan Pencarian -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-filter mr-2 text-indigo-600"></i>
            Filter & Pencarian
        </h2>
        
        <form method="GET" action="{{ route('project.index') }}">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                        <i class="fas fa-search mr-2 text-indigo-600"></i>
                        Cari Proyek
                    </label>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Cari berdasarkan nama proyek..." 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                        <i class="fas fa-tasks mr-2 text-indigo-600"></i>
                        Status Proyek
                    </label>
                    <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>Dalam Proses</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="delayed" {{ request('status') == 'delayed' ? 'selected' : '' }}>Terlambat</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                        <i class="fas fa-building mr-2 text-indigo-600"></i>
                        Klien
                    </label>
                    <select name="client" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors">
                        <option value="">Semua Klien</option>
                        <option value="Toyota" {{ request('client') == 'Toyota' ? 'selected' : '' }}>Toyota</option>
                        <option value="Honda" {{ request('client') == 'Honda' ? 'selected' : '' }}>Honda</option>
                        <option value="Company" {{ request('client') == 'Company' ? 'selected' : '' }}>Company Profile</option>
                    </select>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 mt-6 pt-4 border-t border-gray-100">
                <a href="{{ route('project.index') }}" 
                   class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg flex items-center transition-colors hover:bg-gray-200">
                    <i class="fas fa-refresh mr-2"></i> Reset
                </a>
                <button type="submit" 
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg flex items-center transition-colors">
                    <i class="fas fa-filter mr-2"></i> Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Statistik Ringkas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center">
                <div class="bg-blue-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-layer-group text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Proyek</p>
                    <p class="text-2xl font-bold text-gray-900"></p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center">
                <div class="bg-green-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Selesai</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $projects->where('status', 'completed')->count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center">
                <div class="bg-yellow-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-spinner text-yellow-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Dalam Proses</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $projects->where('status', 'in_progress')->count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center">
                <div class="bg-red-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Terlambat</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $projects->where('status', 'delayed')->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Proyek -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 px-6 py-4 border-b">
            <h2 class="text-lg font-semibold text-indigo-900 flex items-center">
                <i class="fas fa-list-alt mr-2"></i>
                Daftar Proyek
            </h2>
        </div>

        @if($projects->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
            @foreach($projects as $project)
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow overflow-hidden">
                <!-- Header dengan Status -->
                <div class="bg-gradient-to-r from-indigo-50 to-purple-50 px-4 py-3 border-b">
                    <div class="flex justify-between items-center">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                            {{ $project->status == 'completed' ? 'bg-green-100 text-green-800' : 
                               ($project->status == 'in_progress' ? 'bg-blue-100 text-blue-800' : 
                               ($project->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                            <i class="fas 
                                {{ $project->status == 'completed' ? 'fa-check-circle' : 
                                   ($project->status == 'in_progress' ? 'fa-spinner' : 
                                   ($project->status == 'pending' ? 'fa-clock' : 'fa-exclamation-triangle')) }} 
                                mr-1"></i>
                            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                        </span>
                        <div class="dropdown relative">
                            <button class="text-gray-400 hover:text-gray-600 transition-colors">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">{{ $project->nama_proyek }}</h3>
                    <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $project->deskripsi }}</p>

                    <!-- Progress Bar -->
                    @php
                        $completedTasks = $project->tasks->where('status', 'completed')->count();
                        $totalTasks = $project->tasks->count();
                        $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
                    @endphp
                    
                    <div class="mb-4">
                        <div class="flex justify-between text-sm text-gray-600 mb-2">
                            <span>Progress</span>
                            <span class="font-semibold">{{ $progress }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 h-2 rounded-full transition-all duration-300" 
                                 style="width: {{ $progress }}%"></div>
                        </div>
                    </div>

                    <!-- Info Grid -->
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-calendar-day mr-2 text-indigo-600"></i>
                            <span>{{ $project->tanggal_selesai ? \Carbon\Carbon::parse($project->tanggal_selesai)->format('d M Y') : '-' }}</span>
                        </div>
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-users mr-2 text-indigo-600"></i>
                            <span>{{ $project->tasks->unique('assigned_to')->count() }} Orang</span>
                        </div>
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-tasks mr-2 text-indigo-600"></i>
                            <span>{{ $totalTasks }} Task</span>
                        </div>
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle mr-2 text-green-600"></i>
                            <span>{{ $completedTasks }} Selesai</span>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="bg-gray-50 px-4 py-3 border-t">
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-500">
                            Dibuat: 
                        </span>
                        <a href="{{ route('project.show', $project->project_id) }}" 
                           class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center transition-colors">
                            Lihat Detail <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @else
        <!-- Empty State -->
        <div class="text-center py-12 px-6">
            <div class="bg-gray-50 rounded-lg p-8 max-w-md mx-auto">
                <div class="bg-indigo-100 p-4 rounded-full inline-flex items-center justify-center mb-4">
                    <i class="fas fa-folder-open text-indigo-600 text-3xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak ada proyek ditemukan</h3>
                <p class="text-gray-600 mb-4">Coba ubah filter pencarian{{ Auth::user()->role === 'admin' ? ' atau buat proyek baru' : '' }}</p>
                @if(Auth::user()->role === 'admin')
                <a href="{{ route('project.create') }}" 
                   class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg inline-flex items-center transition-colors">
                    <i class="fas fa-plus-circle mr-2"></i> Buat Proyek Pertama
                </a>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .transition-colors {
        transition: all 0.2s ease-in-out;
    }
    
    .hover\:shadow-md:hover {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    
    .bg-gradient-to-r {
        background-image: linear-gradient(to right, var(--tw-gradient-stops));
    }
</style>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
    // Smooth scrolling untuk pagination
    document.addEventListener('DOMContentLoaded', function() {
        const paginationLinks = document.querySelectorAll('.pagination a');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const url = this.href;
                window.scrollTo({ top: 0, behavior: 'smooth' });
                setTimeout(() => { window.location = url; }, 300);
            });
        });
    });
</script>
@endsection