@extends('layouts.app')

@section('title', 'Kalender Proyek')
@section('subtitle', 'Kelola timeline dan deadline proyek Anda')

@section('content')
<div class="flex-1 overflow-y-auto p-6 bg-gray-50">
    <div class="max-w-7xl mx-auto">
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
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">
                                Kalender
                            </span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Kalender Proyek</h1>
                    <p class="text-gray-600 mt-2">Kelola timeline dan deadline proyek-proyek Anda</p>
                </div>
                <div class="flex space-x-2">
                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                        <i class="fas fa-plus mr-2"></i> Tambah Event
                    </button>
                </div>
            </div>
        </div>

        <!-- Calendar Navigation -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                <div class="flex items-center space-x-4">
                    <h2 class="text-xl font-semibold text-gray-800" id="current-month">
                        {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}
                    </h2>
                    <div class="flex space-x-2">
                        <button onclick="changeMonth(-1)" class="p-2 rounded-lg bg-gray-100 hover:bg-gray-200 transition-colors">
                            <i class="fas fa-chevron-left text-gray-600"></i>
                        </button>
                        <button onclick="changeMonth(0)" class="p-2 rounded-lg bg-gray-100 hover:bg-gray-200 transition-colors">
                            <i class="fas fa-calendar-day text-gray-600"></i>
                        </button>
                        <button onclick="changeMonth(1)" class="p-2 rounded-lg bg-gray-100 hover:bg-gray-200 transition-colors">
                            <i class="fas fa-chevron-right text-gray-600"></i>
                        </button>
                    </div>
                </div>
                
                <div class="flex space-x-2">
                    <button class="px-4 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                        <i class="fas fa-calendar-alt mr-2"></i>Bulan
                    </button>
                    <button class="px-4 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                        <i class="fas fa-calendar-week mr-2"></i>Minggu
                    </button>
                    <button class="px-4 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                        <i class="fas fa-calendar-day mr-2"></i>Hari
                    </button>
                </div>
            </div>
        </div>

        <!-- Calendar Grid -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <!-- Week Days Header -->
            <div class="grid grid-cols-7 bg-gray-50 border-b border-gray-200">
                @foreach(['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $day)
                <div class="p-4 text-center text-sm font-medium text-gray-700 uppercase tracking-wider">
                    {{ $day }}
                </div>
                @endforeach
            </div>

            <!-- Calendar Days -->
            <div class="grid grid-cols-7">
                @php
                    $currentDate = \Carbon\Carbon::now();
                    $startOfMonth = $currentDate->copy()->startOfMonth();
                    $endOfMonth = $currentDate->copy()->endOfMonth();
                    $startDay = $startOfMonth->dayOfWeek;
                    $daysInMonth = $endOfMonth->day;
                    
                    // Generate empty cells for days before month starts
                    $calendarDays = [];
                    for ($i = 0; $i < $startDay; $i++) {
                        $calendarDays[] = null;
                    }
                    
                    // Add days of the month
                    for ($day = 1; $day <= $daysInMonth; $day++) {
                        $calendarDays[] = $day;
                    }
                @endphp

                @foreach($calendarDays as $index => $day)
                <div class="min-h-[120px] border border-gray-100 p-2 relative @if(!$day) bg-gray-50 @elseif($day == $currentDate->day) bg-blue-50 @endif">
                    @if($day)
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-sm font-medium @if($day == $currentDate->day) text-blue-600 bg-blue-100 px-2 py-1 rounded-full @else text-gray-700 @endif">
                            {{ $day }}
                        </span>
                        @if($day == $currentDate->day)
                        <span class="text-xs bg-blue-600 text-white px-2 py-1 rounded-full">Hari Ini</span>
                        @endif
                    </div>

                    <!-- Tasks for this day -->
                    <div class="space-y-1 max-h-20 overflow-y-auto scrollbar-hide">
                        @foreach($tasks as $task)
                            @php
                                $taskDate = \Carbon\Carbon::parse($task->deadline);
                                $taskDay = $taskDate->day;
                                $taskMonth = $taskDate->month;
                                $taskYear = $taskDate->year;
                            @endphp
                            @if($taskDay == $day && $taskMonth == $currentDate->month && $taskYear == $currentDate->year)
                            <div class="text-xs p-2 rounded-lg cursor-pointer hover:opacity-90 transition-opacity
                                @switch($task->prioritas)
                                    @case('tinggi')
                                        bg-red-100 border-l-4 border-red-500 text-red-800
                                        @break
                                    @case('sedang')
                                        bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800
                                        @break
                                    @default
                                        bg-green-100 border-l-4 border-green-500 text-green-800
                                @endswitch"
                                onclick="showTaskDetail({{ $task->id }})">
                                <div class="font-medium truncate">{{ $task->judul_tugas }}</div>
                                <div class="text-xs opacity-75">
                                    {{ $taskDate->format('H:i') }} • {{ $task->project->nama_proyek }}
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        <!-- Upcoming Deadlines & Stats -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Upcoming Deadlines -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-hourglass-half mr-2 text-orange-500"></i>
                    Deadline Mendatang
                </h3>
                <div class="space-y-3">
                    @forelse($upcomingTasks as $task)
                    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-orange-50 to-orange-100 rounded-lg border-l-4 border-orange-500">
                        <div class="flex-1 min-w-0">
                            <h4 class="font-medium text-gray-800 truncate">{{ $task->judul_tugas }}</h4>
                            <p class="text-sm text-gray-600 truncate">{{ $task->project->nama_proyek }}</p>
                            <div class="flex items-center mt-1">
                                <span class="text-xs px-2 py-1 rounded-full 
                                    @switch($task->prioritas)
                                        @case('tinggi') bg-red-100 text-red-800 @break
                                        @case('sedang') bg-yellow-100 text-yellow-800 @break
                                        @default bg-green-100 text-green-800
                                    @endswitch">
                                    {{ ucfirst($task->prioritas) }}
                                </span>
                            </div>
                        </div>
                        <div class="text-right ml-4">
                            <p class="text-sm font-medium text-gray-800">
                                {{ \Carbon\Carbon::parse($task->deadline)->format('d M') }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ \Carbon\Carbon::parse($task->deadline)->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-gray-500 py-8">
                        <i class="fas fa-calendar-check text-3xl mb-2 text-gray-300"></i>
                        <p>Tidak ada deadline mendatang</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Calendar Stats -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-chart-pie mr-2 text-indigo-500"></i>
                    Statistik Bulan Ini
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg text-center">
                        <div class="text-2xl font-bold text-blue-600 mb-1">{{ $totalTasks }}</div>
                        <div class="text-sm text-blue-800">Total Tugas</div>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg text-center">
                        <div class="text-2xl font-bold text-green-600 mb-1">{{ $completedTasks }}</div>
                        <div class="text-sm text-green-800">Selesai</div>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg text-center">
                        <div class="text-2xl font-bold text-yellow-600 mb-1">{{ $inProgressTasks }}</div>
                        <div class="text-sm text-yellow-800">Dalam Proses</div>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg text-center">
                        <div class="text-2xl font-bold text-red-600 mb-1">{{ $overdueTasks }}</div>
                        <div class="text-sm text-red-800">Terlambat</div>
                    </div>
                </div>
                
                <!-- Priority Distribution -->
                <div class="mt-6">
                    <h4 class="text-sm font-medium text-gray-700 mb-3">Distribusi Prioritas</h4>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Tinggi</span>
                            <span class="text-sm font-medium text-red-600">{{ $highPriorityTasks }} tugas</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-red-500 h-2 rounded-full" style="width: {{ ($highPriorityTasks / max($totalTasks, 1)) * 100 }}%"></div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Sedang</span>
                            <span class="text-sm font-medium text-yellow-600">{{ $mediumPriorityTasks }} tugas</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-yellow-500 h-2 rounded-full" style="width: {{ ($mediumPriorityTasks / max($totalTasks, 1)) * 100 }}%"></div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Rendah</span>
                            <span class="text-sm font-medium text-green-600">{{ $lowPriorityTasks }} tugas</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: {{ ($lowPriorityTasks / max($totalTasks, 1)) * 100 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Task Detail Modal (akan diimplementasi dengan JavaScript) -->
<div id="taskModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
        <!-- Modal content akan diisi oleh JavaScript -->
    </div>
</div>

<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    
    .calendar-day {
        transition: all 0.2s ease;
    }
    
    .calendar-day:hover {
        background-color: #f8fafc;
    }
    
    .priority-high {
        border-left-color: #ef4444;
    }
    
    .priority-medium {
        border-left-color: #f59e0b;
    }
    
    .priority-low {
        border-left-color: #10b981;
    }
</style>

<script>
    let currentDate = new Date();
    
    function changeMonth(direction) {
        if (direction === 0) {
            currentDate = new Date(); // Reset to current month
        } else {
            currentDate.setMonth(currentDate.getMonth() + direction);
        }
        updateCalendar();
    }
    
    function updateCalendar() {
        const monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        
        document.getElementById('current-month').textContent = 
            `${monthNames[currentDate.getMonth()]} ${currentDate.getFullYear()}`;
        
        // TODO: Implement AJAX to load tasks for the selected month
        console.log('Loading tasks for:', currentDate.getMonth() + 1, currentDate.getFullYear());
    }
    
    function showTaskDetail(taskId) {
        // TODO: Implement modal to show task details
        console.log('Showing details for task:', taskId);
        
        const modal = document.getElementById('taskModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    
    // Close modal when clicking outside
    document.getElementById('taskModal').addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.add('hidden');
            this.classList.remove('flex');
        }
    });
    
    // Initialize calendar
    document.addEventListener('DOMContentLoaded', function() {
        updateCalendar();
    });
</script>
@endsection