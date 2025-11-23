@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-hidden flex flex-col bg-gradient-to-br from-blue-50 to-indigo-50">
    <!-- Header with Project Switcher -->
    <div class="bg-white border-b border-gray-200 px-6 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <h1 class="text-2xl font-bold text-gray-800">Kanban Board</h1>

                <!-- Project Selector -->
                <select id="projectSelector" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white">
                    <option value="">Semua Proyek</option>
                    @foreach($projects as $project)
                    <option value="{{ $project->project_id }}" {{ request('project_id') == $project->project_id ? 'selected' : '' }}>
                        {{ $project->nama_proyek }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center space-x-3">
                <!-- View Toggle -->
                <div class="flex bg-gray-100 rounded-lg p-1">
                    <a href="{{ route('task.kanban') }}"
                        class="px-3 py-1.5 text-sm font-medium rounded-md bg-white text-indigo-600 shadow-sm">
                        <i class="fas fa-columns mr-1"></i> Board
                    </a>
                    <a href="{{ route('task.index') }}"
                        class="px-3 py-1.5 text-sm font-medium rounded-md text-gray-600 hover:text-gray-900">
                        <i class="fas fa-list mr-1"></i> List
                    </a>
                </div>

                <!-- Quick Filters -->
                <div class="flex items-center space-x-2" x-data="{ open: false }">
                    <button @click="open = !open" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>

                    <!-- Filter Dropdown -->
                    <div x-show="open"
                        @click.away="open = false"
                        class="absolute top-16 right-6 w-64 bg-white rounded-lg shadow-lg border border-gray-200 p-4 z-50"
                        style="display: none;">
                        <h3 class="font-medium text-gray-900 mb-3">Filter Tugas</h3>

                        <div class="space-y-3">
                            <div>
                                <label class="text-sm text-gray-600 mb-1 block">Prioritas</label>
                                <div class="flex flex-wrap gap-2">
                                    <button class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700 hover:bg-red-200">
                                        <i class="fas fa-circle text-red-500 mr-1" style="font-size: 6px;"></i> Tinggi
                                    </button>
                                    <button class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700 hover:bg-yellow-200">
                                        <i class="fas fa-circle text-yellow-500 mr-1" style="font-size: 6px;"></i> Sedang
                                    </button>
                                    <button class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 hover:bg-green-200">
                                        <i class="fas fa-circle text-green-500 mr-1" style="font-size: 6px;"></i> Rendah
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label class="text-sm text-gray-600 mb-1 block">Anggota Tim</label>
                                <select class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                                    <option>Semua Anggota</option>
                                    @foreach($teamMembers ?? [] as $member)
                                    <option>{{ $member->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Task Button -->
                <button onclick="openAddTaskModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors shadow-sm">
                    <i class="fas fa-plus mr-2"></i> Tambah Task
                </button>
            </div>
        </div>
    </div>

    <!-- Kanban Board -->
    <div class="flex-1 overflow-x-auto overflow-y-hidden p-6">
        <div class="flex space-x-4 h-full min-w-max">

            <!-- Column: To Do -->
            <div class="flex-shrink-0 w-80 flex flex-col bg-gray-100 rounded-lg">
                <div class="px-4 py-3 border-b border-gray-200 bg-white rounded-t-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-gray-500 mr-2"></div>
                            <h3 class="font-semibold text-gray-700">To Do</h3>
                            <span class="ml-2 px-2 py-0.5 text-xs font-medium bg-gray-200 text-gray-700 rounded-full">
                                {{ $tasks->where('status', 'pending')->count() }}
                            </span>
                        </div>
                        <button class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-3 space-y-3" id="todo-column">
                    @foreach($tasks->where('status', 'pending') as $task)
                    <div class="task-card bg-white rounded-lg p-4 shadow-sm hover:shadow-md transition-shadow cursor-pointer border-l-4 
                        {{ $task->task_priority == 'high' ? 'border-red-500' : ($task->task_priority == 'medium' ? 'border-yellow-500' : 'border-green-500') }}"
                        draggable="true" data-task-id="{{ $task->task_id }}">

                        <!-- Task Header -->
                        <div class="flex items-start justify-between mb-3">
                            <h4 class="font-medium text-gray-900 text-sm leading-tight flex-1">{{ $task->nama_task }}</h4>
                            <button class="text-gray-400 hover:text-gray-600 ml-2">
                                <i class="fas fa-pencil-alt text-xs"></i>
                            </button>
                        </div>

                        <!-- Task Tags -->
                        <div class="flex flex-wrap gap-1 mb-3">
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $task->task_priority == 'high' ? 'bg-red-100 text-red-700' : 
                                   ($task->task_priority == 'medium' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700') }}">
                                {{ ucfirst($task->task_priority) }}
                            </span>
                            @if($task->project)
                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                                {{ Str::limit($task->project->nama_proyek, 15) }}
                            </span>
                            @endif
                        </div>

                        <!-- Task Footer -->
                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <div class="flex items-center space-x-2">
                                @if($task->deadline)
                                <span class="flex items-center {{ \Carbon\Carbon::parse($task->deadline)->isPast() ? 'text-red-600' : '' }}">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ \Carbon\Carbon::parse($task->deadline)->format('d M') }}
                                </span>
                                @endif

                                <span class="flex items-center">
                                    <i class="far fa-comment mr-1"></i> 0
                                </span>

                                <span class="flex items-center">
                                    <i class="far fa-paperclip mr-1"></i> 0
                                </span>
                            </div>

                            @if($task->assigned_to)
                            <div class="w-6 h-6 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white text-xs font-medium">
                                {{ substr($task->assigned_to, 0, 1) }}
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach

                    <!-- Add Card Button -->
                    <button onclick="openAddTaskModal('pending')" class="w-full px-4 py-3 text-left text-sm text-gray-600 hover:bg-white hover:shadow-sm rounded-lg transition-all">
                        <i class="fas fa-plus mr-2"></i> Tambah Task
                    </button>
                </div>
            </div>

            <!-- Column: In Progress -->
            <div class="flex-shrink-0 w-80 flex flex-col bg-blue-50 rounded-lg">
                <div class="px-4 py-3 border-b border-blue-100 bg-white rounded-t-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-blue-500 mr-2"></div>
                            <h3 class="font-semibold text-gray-700">In Progress</h3>
                            <span class="ml-2 px-2 py-0.5 text-xs font-medium bg-blue-100 text-blue-700 rounded-full">
                                {{ $tasks->where('status', 'in_progress')->count() }}
                            </span>
                        </div>
                        <button class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-3 space-y-3" id="inprogress-column">
                    @foreach($tasks->where('status', 'in_progress') as $task)
                    <div class="task-card bg-white rounded-lg p-4 shadow-sm hover:shadow-md transition-shadow cursor-pointer border-l-4 
                        {{ $task->task_priority == 'high' ? 'border-red-500' : ($task->task_priority == 'medium' ? 'border-yellow-500' : 'border-green-500') }}"
                        draggable="true" data-task-id="{{ $task->task_id }}">

                        <div class="flex items-start justify-between mb-3">
                            <h4 class="font-medium text-gray-900 text-sm leading-tight flex-1">{{ $task->nama_task }}</h4>
                            <button class="text-gray-400 hover:text-gray-600 ml-2">
                                <i class="fas fa-pencil-alt text-xs"></i>
                            </button>
                        </div>

                        <div class="flex flex-wrap gap-1 mb-3">
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $task->task_priority == 'high' ? 'bg-red-100 text-red-700' : 
                                   ($task->task_priority == 'medium' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700') }}">
                                {{ ucfirst($task->task_priority) }}
                            </span>
                            @if($task->project)
                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                                {{ Str::limit($task->project->nama_proyek, 15) }}
                            </span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <div class="flex items-center space-x-2">
                                @if($task->deadline)
                                <span class="flex items-center {{ \Carbon\Carbon::parse($task->deadline)->isPast() ? 'text-red-600' : '' }}">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ \Carbon\Carbon::parse($task->deadline)->format('d M') }}
                                </span>
                                @endif
                                <span class="flex items-center">
                                    <i class="far fa-comment mr-1"></i> 0
                                </span>
                            </div>

                            @if($task->assigned_to)
                            <div class="w-6 h-6 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white text-xs font-medium">
                                {{ substr($task->assigned_to, 0, 1) }}
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach

                    <button onclick="openAddTaskModal('in_progress')" class="w-full px-4 py-3 text-left text-sm text-gray-600 hover:bg-white hover:shadow-sm rounded-lg transition-all">
                        <i class="fas fa-plus mr-2"></i> Tambah Task
                    </button>
                </div>
            </div>

            <!-- Column: Review -->
            <div class="flex-shrink-0 w-80 flex flex-col bg-purple-50 rounded-lg">
                <div class="px-4 py-3 border-b border-purple-100 bg-white rounded-t-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-purple-500 mr-2"></div>
                            <h3 class="font-semibold text-gray-700">Review</h3>
                            <span class="ml-2 px-2 py-0.5 text-xs font-medium bg-purple-100 text-purple-700 rounded-full">
                                {{ $tasks->where('status', 'review')->count() }}
                            </span>
                        </div>
                        <button class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-3 space-y-3" id="review-column">
                    @foreach($tasks->where('status', 'review') as $task)
                    <div class="task-card bg-white rounded-lg p-4 shadow-sm hover:shadow-md transition-shadow cursor-pointer border-l-4 
                        {{ $task->task_priority == 'high' ? 'border-red-500' : ($task->task_priority == 'medium' ? 'border-yellow-500' : 'border-green-500') }}"
                        draggable="true" data-task-id="{{ $task->task_id }}">

                        <div class="flex items-start justify-between mb-3">
                            <h4 class="font-medium text-gray-900 text-sm leading-tight flex-1">{{ $task->nama_task }}</h4>
                            <button class="text-gray-400 hover:text-gray-600 ml-2">
                                <i class="fas fa-pencil-alt text-xs"></i>
                            </button>
                        </div>

                        <div class="flex flex-wrap gap-1 mb-3">
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $task->task_priority == 'high' ? 'bg-red-100 text-red-700' : 
                                   ($task->task_priority == 'medium' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700') }}">
                                {{ ucfirst($task->task_priority) }}
                            </span>
                            @if($task->project)
                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                                {{ Str::limit($task->project->nama_proyek, 15) }}
                            </span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <div class="flex items-center space-x-2">
                                @if($task->deadline)
                                <span class="flex items-center {{ \Carbon\Carbon::parse($task->deadline)->isPast() ? 'text-red-600' : '' }}">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ \Carbon\Carbon::parse($task->deadline)->format('d M') }}
                                </span>
                                @endif
                                <span class="flex items-center">
                                    <i class="far fa-comment mr-1"></i> 0
                                </span>
                            </div>

                            @if($task->assigned_to)
                            <div class="w-6 h-6 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white text-xs font-medium">
                                {{ substr($task->assigned_to, 0, 1) }}
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach

                    <button onclick="openAddTaskModal('review')" class="w-full px-4 py-3 text-left text-sm text-gray-600 hover:bg-white hover:shadow-sm rounded-lg transition-all">
                        <i class="fas fa-plus mr-2"></i> Tambah Task
                    </button>
                </div>
            </div>

            <!-- Column: Completed -->
            <div class="flex-shrink-0 w-80 flex flex-col bg-green-50 rounded-lg">
                <div class="px-4 py-3 border-b border-green-100 bg-white rounded-t-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-green-500 mr-2"></div>
                            <h3 class="font-semibold text-gray-700">Completed</h3>
                            <span class="ml-2 px-2 py-0.5 text-xs font-medium bg-green-100 text-green-700 rounded-full">
                                {{ $tasks->where('status', 'completed')->count() }}
                            </span>
                        </div>
                        <button class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-3 space-y-3" id="completed-column">
                    @foreach($tasks->where('status', 'completed') as $task)
                    <div class="task-card bg-white rounded-lg p-4 shadow-sm hover:shadow-md transition-shadow cursor-pointer border-l-4 border-green-500 opacity-75"
                        draggable="true" data-task-id="{{ $task->task_id }}">

                        <div class="flex items-start justify-between mb-3">
                            <h4 class="font-medium text-gray-900 text-sm leading-tight flex-1 line-through">{{ $task->nama_task }}</h4>
                            <button class="text-gray-400 hover:text-gray-600 ml-2">
                                <i class="fas fa-check-circle text-green-500"></i>
                            </button>
                        </div>

                        <div class="flex flex-wrap gap-1 mb-3">
                            @if($task->project)
                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                                {{ Str::limit($task->project->nama_proyek, 15) }}
                            </span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <div class="flex items-center space-x-2">
                                <span class="flex items-center text-green-600">
                                    <i class="fas fa-check mr-1"></i> Selesai
                                </span>
                            </div>

                            @if($task->assigned_to)
                            <div class="w-6 h-6 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white text-xs font-medium">
                                {{ substr($task->assigned_to, 0, 1) }}
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Quick Add Task Modal -->
<div id="addTaskModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between rounded-t-xl">
            <h2 class="text-xl font-bold text-gray-900">Tambah Task Baru</h2>
            <button onclick="closeAddTaskModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <form action="{{ route('task.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="status" id="task-status" value="pending">

            <!-- Task Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Task *</label>
                <input type="text" name="nama_task" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                    placeholder="Apa yang perlu dikerjakan?">
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                    placeholder="Detail task..."></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <!-- Project -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Proyek *</label>
                    <select name="project_id" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">Pilih Proyek</option>
                        @foreach($projects ?? [] as $project)
                        <option value="{{ $project->project_id }}">{{ $project->nama_proyek }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Priority -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prioritas *</label>
                    <select name="task_priority" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="low">Rendah</option>
                        <option value="medium" selected>Sedang</option>
                        <option value="high">Tinggi</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <!-- Assignee -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ditugaskan Ke</label>
                    <select name="assigned_to"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">Pilih Anggota</option>
                        @foreach($teamMembers ?? [] as $member)
                        <option value="{{ $member->nama }}">{{ $member->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Deadline -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deadline</label>
                    <input type="date" name="deadline"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t">
                <button type="button" onclick="closeAddTaskModal()"
                    class="px-6 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i> Tambah Task
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Scrollbar styling */
    .overflow-y-auto::-webkit-scrollbar {
        width: 8px;
    }

    .overflow-y-auto::-webkit-scrollbar-track {
        background: transparent;
    }

    .overflow-y-auto::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.2);
        border-radius: 4px;
    }

    .overflow-y-auto::-webkit-scrollbar-thumb:hover {
        background: rgba(0, 0, 0, 0.3);
    }

    /* Drag and drop styles */
    .task-card.dragging {
        opacity: 0.5;
        transform: rotate(2deg);
    }

    .task-card {
        transition: all 0.2s ease;
    }

    .task-card:hover {
        transform: translateY(-2px);
    }

    .drag-over {
        background-color: rgba(99, 102, 241, 0.1);
        border: 2px dashed #6366f1;
    }
</style>

<script>
    // Drag and Drop Functionality
    let draggedElement = null;

    document.addEventListener('DOMContentLoaded', function() {
        initDragAndDrop();
        initProjectSelector();
    });

    function initDragAndDrop() {
        const taskCards = document.querySelectorAll('.task-card');
        const columns = document.querySelectorAll('[id$="-column"]');

        taskCards.forEach(card => {
            card.addEventListener('dragstart', handleDragStart);
            card.addEventListener('dragend', handleDragEnd);
        });

        columns.forEach(column => {
            column.addEventListener('dragover', handleDragOver);
            column.addEventListener('drop', handleDrop);
            column.addEventListener('dragleave', handleDragLeave);
        });
    }

    function handleDragStart(e) {
        draggedElement = this;
        this.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/html', this.innerHTML);
    }

    function handleDragEnd(e) {
        this.classList.remove('dragging');
    }

    function handleDragOver(e) {
        if (e.preventDefault) {
            e.preventDefault();
        }
        e.dataTransfer.dropEffect = 'move';
        this.classList.add('drag-over');
        return false;
    }

    function handleDragLeave(e) {
        this.classList.remove('drag-over');
    }

    function handleDrop(e) {
        if (e.stopPropagation) {
            e.stopPropagation();
        }

        this.classList.remove('drag-over');

        if (draggedElement != this) {
            // Get the new status from column ID
            const columnId = this.id;
            const newStatus = columnId.replace('-column', '');
            const taskId = draggedElement.dataset.taskId;

            // Append card to new column
            this.insertBefore(draggedElement, this.lastElementChild);

            // Update status via AJAX
            updateTaskStatus(taskId, newStatus);
        }

        return false;
    }

    function updateTaskStatus(taskId, newStatus) {
        // Convert column id to database status
        const statusMap = {
            'todo': 'pending',
            'inprogress': 'in_progress',
            'review': 'review',
            'completed': 'completed'
        };

        const dbStatus = statusMap[newStatus] || newStatus;

        fetch(`/task/${taskId}/update-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    status: dbStatus
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success notification
                    showNotification('Task berhasil dipindahkan!', 'success');

                    // Update counter badges
                    updateCounters();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Gagal memperbarui status task', 'error');
            });
    }

    function updateCounters() {
        // Count cards in each column and update badges
        const columns = document.querySelectorAll('[id$="-column"]');
        columns.forEach(column => {
            const count = column.querySelectorAll('.task-card').length;
            const badge = column.previousElementSibling.querySelector('.rounded-full');
            if (badge) {
                badge.textContent = count;
            }
        });
    }

    function initProjectSelector() {
        const selector = document.getElementById('projectSelector');
        if (selector) {
            selector.addEventListener('change', function() {
                const projectId = this.value;
                window.location.href = projectId ?
                    `{{ route('task.kanban') }}?project_id=${projectId}` :
                    `{{ route('task.kanban') }}`;
            });
        }
    }

    function openAddTaskModal(status = 'pending') {
        document.getElementById('addTaskModal').classList.remove('hidden');
        document.getElementById('task-status').value = status;
        document.body.style.overflow = 'hidden';
    }

    function closeAddTaskModal() {
        document.getElementById('addTaskModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    } text-white animate-fade-in-down`;
        notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i>
            <span>${message}</span>
        </div>
    `;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    // Close modal when clicking outside
    document.getElementById('addTaskModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeAddTaskModal();
        }
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Escape to close modal
        if (e.key === 'Escape') {
            closeAddTaskModal();
        }

        // Ctrl/Cmd + K to open add task
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            openAddTaskModal();
        }
    });
</script>
@endsection