@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-hidden flex flex-col bg-gradient-to-br from-blue-50 to-indigo-50" x-data="kanbanBoard()">

    <!-- Header with Advanced Filters -->
    <div class="bg-white border-b border-gray-200 px-6 py-4">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-4">
                <h1 class="text-2xl font-bold text-gray-800">Kanban Board</h1>

                <!-- Project Selector -->
                <select x-model="selectedProject" @change="filterTasks()"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white">
                    <option value="">Semua Proyek</option>
                    @foreach($projects as $project)
                    <option value="{{ $project->project_id }}">{{ $project->nama_proyek }}</option>
                    @endforeach
                </select>

                <!-- Search Bar -->
                <div class="relative">
                    <input type="text" x-model="searchQuery" @input.debounce.300ms="filterTasks()"
                        placeholder="Cari task..."
                        class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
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

                <!-- Bulk Actions (shows when tasks selected) -->
                <div x-show="selectedTasks.length > 0"
                    x-transition
                    class="flex items-center space-x-2 px-4 py-2 bg-indigo-50 rounded-lg border border-indigo-200">
                    <span class="text-sm font-medium text-indigo-700">
                        <span x-text="selectedTasks.length"></span> dipilih
                    </span>
                    <button @click="bulkDelete()" class="text-sm text-red-600 hover:text-red-800">
                        <i class="fas fa-trash mr-1"></i> Hapus
                    </button>
                    <button @click="selectedTasks = []" class="text-sm text-gray-600 hover:text-gray-800">
                        <i class="fas fa-times mr-1"></i> Batal
                    </button>
                </div>

                <!-- Add Task Button -->
                <button @click="openAddTaskModal()"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors shadow-sm">
                    <i class="fas fa-plus mr-2"></i> Tambah Task
                </button>
            </div>
        </div>

        <!-- Active Filter Chips -->
        <div x-show="activeFilters.length > 0" class="flex flex-wrap gap-2">
            <template x-for="filter in activeFilters" :key="filter.id">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                    <span x-text="filter.label"></span>
                    <button @click="removeFilter(filter.id)" class="ml-2 hover:text-indigo-600">
                        <i class="fas fa-times"></i>
                    </button>
                </span>
            </template>
            <button @click="clearAllFilters()" class="text-xs text-gray-600 hover:text-gray-800 underline">
                Clear All
            </button>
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
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border py-1 z-50"
                                style="display: none;">
                                <button class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50">
                                    <i class="fas fa-plus mr-2"></i> Tambah Task
                                </button>
                                <button class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50">
                                    <i class="fas fa-sort mr-2"></i> Sort by Priority
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-3 space-y-3" id="todo-column"
                    @drop="handleDrop($event, 'pending')"
                    @dragover.prevent
                    @dragenter.prevent>
                    @foreach($tasks->where('status', 'pending') as $task)
                    <div class="task-card group relative bg-white rounded-lg p-4 shadow-sm hover:shadow-md transition-all cursor-pointer border-l-4 
                        {{ ($task->is_important && $task->prioritas == 'tinggi') ? 'border-red-500' : 
                           (($task->is_important && $task->prioritas == 'sedang') ? 'border-yellow-500' : 
                           (($task->is_important && $task->prioritas == 'rendah') ? 'border-green-500' : 'border-gray-300')) }}"
                        draggable="true"
                        data-task-id="{{ $task->task_id }}"
                        @dragstart="handleDragStart($event, {{ $task->task_id }})"
                        @click="openTaskDetail({{ $task->task_id }})">

                        <!-- Checkbox for Bulk Select -->
                        <input type="checkbox"
                            @click.stop
                            x-model="selectedTasks"
                            value="{{ $task->task_id }}"
                            class="absolute top-3 left-3 opacity-0 group-hover:opacity-100 transition-opacity">

                        <!-- Task Header -->
                        <div class="flex items-start justify-between mb-3">
                            <h4 class="font-medium text-gray-900 text-sm leading-tight flex-1 pl-6"
                                x-data="{ editing: false, value: '{{ $task->nama_task }}' }"
                                @dblclick.stop="editing = true">
                                <span x-show="!editing" x-text="value"></span>
                                <input x-show="editing"
                                    x-model="value"
                                    @blur="editing = false; updateTaskTitle({{ $task->task_id }}, value)"
                                    @keydown.enter="editing = false; updateTaskTitle({{ $task->task_id }}, value)"
                                    @keydown.escape="editing = false"
                                    @click.stop
                                    class="w-full px-2 py-1 border rounded"
                                    style="display: none;">
                            </h4>

                            <!-- Card Actions Dropdown -->
                            <div class="relative" x-data="{ open: false }" @click.stop>
                                <button @click="open = !open"
                                    class="opacity-0 group-hover:opacity-100 text-gray-400 hover:text-gray-600 ml-2 transition-opacity">
                                    <i class="fas fa-ellipsis-v text-xs"></i>
                                </button>
                                <div x-show="open" @click.away="open = false"
                                    class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border py-1 z-50"
                                    style="display: none;">
                                    <button @click="editTask({{ $task->task_id }})"
                                        class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 flex items-center">
                                        <i class="fas fa-edit mr-2 text-blue-600"></i> Edit
                                    </button>
                                    <button @click="duplicateTask({{ $task->task_id }})"
                                        class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 flex items-center">
                                        <i class="fas fa-copy mr-2 text-green-600"></i> Duplicate
                                    </button>
                                    <button @click="archiveTask({{ $task->task_id }})"
                                        class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 flex items-center">
                                        <i class="fas fa-archive mr-2 text-yellow-600"></i> Archive
                                    </button>
                                    <hr class="my-1">
                                    <button @click="deleteTask({{ $task->task_id }})"
                                        class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 flex items-center text-red-600">
                                        <i class="fas fa-trash mr-2"></i> Delete
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Task Tags -->
                        <div class="flex flex-wrap gap-1 mb-3">
                            @if($task->is_important && $task->prioritas)
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $task->prioritas == 'tinggi' ? 'bg-red-100 text-red-700' : 
                                   ($task->prioritas == 'sedang' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700') }}">
                                {{ ucfirst($task->prioritas) }}
                            </span>
                            @endif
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
                                    <i class="far fa-comment mr-1"></i> {{ $task->comments->count() ?? 0 }}
                                </span>
                                <span class="flex items-center">
                                    <i class="far fa-paperclip mr-1"></i> {{ $task->files->count() ?? 0 }}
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

                    <button @click="openAddTaskModal('pending')"
                        class="w-full px-4 py-3 text-left text-sm text-gray-600 hover:bg-white hover:shadow-sm rounded-lg transition-all">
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
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border py-1 z-50"
                                style="display: none;">
                                <button class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50">
                                    <i class="fas fa-plus mr-2"></i> Tambah Task
                                </button>
                                <button class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50">
                                    <i class="fas fa-sort mr-2"></i> Sort by Priority
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-3 space-y-3" id="inprogress-column"
                    @drop="handleDrop($event, 'in_progress')"
                    @dragover.prevent
                    @dragenter.prevent>
                    @foreach($tasks->where('status', 'in_progress') as $task)
                    <div class="task-card group relative bg-white rounded-lg p-4 shadow-sm hover:shadow-md transition-all cursor-pointer border-l-4 
                        {{ ($task->is_important && $task->prioritas == 'tinggi') ? 'border-red-500' : 
                           (($task->is_important && $task->prioritas == 'sedang') ? 'border-yellow-500' : 
                           (($task->is_important && $task->prioritas == 'rendah') ? 'border-green-500' : 'border-gray-300')) }}"
                        draggable="true"
                        data-task-id="{{ $task->task_id }}"
                        @dragstart="handleDragStart($event, {{ $task->task_id }})"
                        @click="openTaskDetail({{ $task->task_id }})">

                        <input type="checkbox"
                            @click.stop
                            x-model="selectedTasks"
                            value="{{ $task->task_id }}"
                            class="absolute top-3 left-3 opacity-0 group-hover:opacity-100 transition-opacity">

                        <div class="flex items-start justify-between mb-3">
                            <h4 class="font-medium text-gray-900 text-sm leading-tight flex-1 pl-6"
                                x-data="{ editing: false, value: '{{ $task->nama_task }}' }"
                                @dblclick.stop="editing = true">
                                <span x-show="!editing" x-text="value"></span>
                                <input x-show="editing"
                                    x-model="value"
                                    @blur="editing = false; updateTaskTitle({{ $task->task_id }}, value)"
                                    @keydown.enter="editing = false; updateTaskTitle({{ $task->task_id }}, value)"
                                    @keydown.escape="editing = false"
                                    @click.stop
                                    class="w-full px-2 py-1 border rounded"
                                    style="display: none;">
                            </h4>

                            <div class="relative" x-data="{ open: false }" @click.stop>
                                <button @click="open = !open"
                                    class="opacity-0 group-hover:opacity-100 text-gray-400 hover:text-gray-600 ml-2 transition-opacity">
                                    <i class="fas fa-ellipsis-v text-xs"></i>
                                </button>
                                <div x-show="open" @click.away="open = false"
                                    class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border py-1 z-50"
                                    style="display: none;">
                                    <button @click="editTask({{ $task->task_id }})"
                                        class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 flex items-center">
                                        <i class="fas fa-edit mr-2 text-blue-600"></i> Edit
                                    </button>
                                    <button @click="duplicateTask({{ $task->task_id }})"
                                        class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 flex items-center">
                                        <i class="fas fa-copy mr-2 text-green-600"></i> Duplicate
                                    </button>
                                    <button @click="archiveTask({{ $task->task_id }})"
                                        class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 flex items-center">
                                        <i class="fas fa-archive mr-2 text-yellow-600"></i> Archive
                                    </button>
                                    <hr class="my-1">
                                    <button @click="deleteTask({{ $task->task_id }})"
                                        class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 flex items-center text-red-600">
                                        <i class="fas fa-trash mr-2"></i> Delete
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-1 mb-3">
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ ($task->is_important && $task->prioritas == 'tinggi') ? 'bg-red-100 text-red-700' : 
                                   (($task->is_important && $task->prioritas == 'sedang') ? 'bg-yellow-100 text-yellow-700' : 
                                   (($task->is_important && $task->prioritas == 'rendah') ? 'bg-green-100 text-green-700' : '')) }}">
                                {{ $task->is_important && $task->prioritas ? ucfirst($task->prioritas) : '' }}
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
                                    <i class="far fa-comment mr-1"></i> {{ $task->comments->count() ?? 0 }}
                                </span>
                                <span class="flex items-center">
                                    <i class="far fa-paperclip mr-1"></i> {{ $task->files->count() ?? 0 }}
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

                    <button @click="openAddTaskModal('in_progress')"
                        class="w-full px-4 py-3 text-left text-sm text-gray-600 hover:bg-white hover:shadow-sm rounded-lg transition-all">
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
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border py-1 z-50"
                                style="display: none;">
                                <button class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50">
                                    <i class="fas fa-plus mr-2"></i> Tambah Task
                                </button>
                                <button class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50">
                                    <i class="fas fa-sort mr-2"></i> Sort by Priority
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-3 space-y-3" id="review-column"
                    @drop="handleDrop($event, 'review')"
                    @dragover.prevent
                    @dragenter.prevent>
                    @foreach($tasks->where('status', 'review') as $task)
                    <div class="task-card group relative bg-white rounded-lg p-4 shadow-sm hover:shadow-md transition-all cursor-pointer border-l-4 
                        {{ ($task->is_important && $task->prioritas == 'tinggi') ? 'border-red-500' : 
                           (($task->is_important && $task->prioritas == 'sedang') ? 'border-yellow-500' : 
                           (($task->is_important && $task->prioritas == 'rendah') ? 'border-green-500' : 'border-gray-300')) }}"
                        draggable="true"
                        data-task-id="{{ $task->task_id }}"
                        @dragstart="handleDragStart($event, {{ $task->task_id }})"
                        @click="openTaskDetail({{ $task->task_id }})">

                        <input type="checkbox"
                            @click.stop
                            x-model="selectedTasks"
                            value="{{ $task->task_id }}"
                            class="absolute top-3 left-3 opacity-0 group-hover:opacity-100 transition-opacity">

                        <div class="flex items-start justify-between mb-3">
                            <h4 class="font-medium text-gray-900 text-sm leading-tight flex-1 pl-6"
                                x-data="{ editing: false, value: '{{ $task->nama_task }}' }"
                                @dblclick.stop="editing = true">
                                <span x-show="!editing" x-text="value"></span>
                                <input x-show="editing"
                                    x-model="value"
                                    @blur="editing = false; updateTaskTitle({{ $task->task_id }}, value)"
                                    @keydown.enter="editing = false; updateTaskTitle({{ $task->task_id }}, value)"
                                    @keydown.escape="editing = false"
                                    @click.stop
                                    class="w-full px-2 py-1 border rounded"
                                    style="display: none;">
                            </h4>

                            <div class="relative" x-data="{ open: false }" @click.stop>
                                <button @click="open = !open"
                                    class="opacity-0 group-hover:opacity-100 text-gray-400 hover:text-gray-600 ml-2 transition-opacity">
                                    <i class="fas fa-ellipsis-v text-xs"></i>
                                </button>
                                <div x-show="open" @click.away="open = false"
                                    class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border py-1 z-50"
                                    style="display: none;">
                                    <button @click="editTask({{ $task->task_id }})"
                                        class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 flex items-center">
                                        <i class="fas fa-edit mr-2 text-blue-600"></i> Edit
                                    </button>
                                    <button @click="duplicateTask({{ $task->task_id }})"
                                        class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 flex items-center">
                                        <i class="fas fa-copy mr-2 text-green-600"></i> Duplicate
                                    </button>
                                    <button @click="archiveTask({{ $task->task_id }})"
                                        class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 flex items-center">
                                        <i class="fas fa-archive mr-2 text-yellow-600"></i> Archive
                                    </button>
                                    <hr class="my-1">
                                    <button @click="deleteTask({{ $task->task_id }})"
                                        class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 flex items-center text-red-600">
                                        <i class="fas fa-trash mr-2"></i> Delete
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-1 mb-3">
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ ($task->is_important && $task->prioritas == 'tinggi') ? 'bg-red-100 text-red-700' : 
                                   (($task->is_important && $task->prioritas == 'sedang') ? 'bg-yellow-100 text-yellow-700' : 
                                   (($task->is_important && $task->prioritas == 'rendah') ? 'bg-green-100 text-green-700' : '')) }}">
                                {{ $task->is_important && $task->prioritas ? ucfirst($task->prioritas) : '' }}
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
                                    <i class="far fa-comment mr-1"></i> {{ $task->comments->count() ?? 0 }}
                                </span>
                                <span class="flex items-center">
                                    <i class="far fa-paperclip mr-1"></i> {{ $task->files->count() ?? 0 }}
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

                    <button @click="openAddTaskModal('review')"
                        class="w-full px-4 py-3 text-left text-sm text-gray-600 hover:bg-white hover:shadow-sm rounded-lg transition-all">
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

                <div class="flex-1 overflow-y-auto p-3 space-y-3" id="completed-column"
                    @drop="handleDrop($event, 'completed')"
                    @dragover.prevent
                    @dragenter.prevent>
                    @foreach($tasks->where('status', 'completed') as $task)
                    <div class="task-card group relative bg-white rounded-lg p-4 shadow-sm hover:shadow-md transition-all cursor-pointer border-l-4 border-green-500 opacity-75"
                        draggable="true"
                        data-task-id="{{ $task->task_id }}"
                        @dragstart="handleDragStart($event, {{ $task->task_id }})"
                        @click="openTaskDetail({{ $task->task_id }})">

                        <input type="checkbox"
                            @click.stop
                            x-model="selectedTasks"
                            value="{{ $task->task_id }}"
                            class="absolute top-3 left-3 opacity-0 group-hover:opacity-100 transition-opacity">

                        <div class="flex items-start justify-between mb-3">
                            <h4 class="font-medium text-gray-900 text-sm leading-tight flex-1 pl-6 line-through">{{ $task->nama_task }}</h4>
                            <button class="opacity-0 group-hover:opacity-100 text-gray-400 hover:text-gray-600 ml-2 transition-opacity">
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
                                <span class="flex items-center">
                                    <i class="far fa-comment mr-1"></i> {{ $task->comments->count() ?? 0 }}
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

    <!-- Task Detail Sidebar -->
    <div x-show="showTaskDetail"
        x-transition:enter="transform transition ease-in-out duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transform transition ease-in-out duration-300"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed right-0 top-0 h-full w-96 bg-white shadow-2xl z-50 overflow-y-auto"
        style="display: none;">

        <div class="p-6">
            <!-- Close Button -->
            <div class="flex items-start justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900" x-text="currentTask.nama_task"></h2>
                <button @click="closeTaskDetail()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Quick Actions -->
            <div class="flex gap-2 mb-6">
                <button class="flex-1 px-3 py-2 text-sm border rounded-lg hover:bg-gray-50">
                    <i class="fas fa-edit mr-1"></i> Edit
                </button>
                <button class="flex-1 px-3 py-2 text-sm border rounded-lg hover:bg-gray-50">
                    <i class="fas fa-copy mr-1"></i> Duplicate
                </button>
                <button class="flex-1 px-3 py-2 text-sm border rounded-lg hover:bg-gray-50 text-red-600">
                    <i class="fas fa-trash mr-1"></i> Delete
                </button>
            </div>

            <!-- Task Details Fields -->
            <div class="space-y-4">

                <!-- Status -->
                <div>
                    <label class="text-sm text-gray-600 mb-2 block font-medium">Status</label>
                    <select x-model="currentTask.status"
                        @change="updateTaskStatus(currentTask.task_id, currentTask.status)"
                        class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <option value="pending">To Do</option>
                        <option value="in_progress">In Progress</option>
                        <option value="review">Review</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>

                <!-- Priority: Important/Not Important -->
                <div>
                    <label class="text-sm text-gray-600 mb-2 block font-medium">Important</label>
                    <div class="flex gap-2 mb-3">
                        <button @click="currentTask.is_important = true; updateTaskImportant()"
                            :class="currentTask.is_important ? 'bg-indigo-600 text-white' : 'bg-gray-100'"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            Important
                        </button>
                        <button @click="currentTask.is_important = false; updateTaskImportant()"
                            :class="!currentTask.is_important ? 'bg-gray-600 text-white' : 'bg-gray-100'"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            Not Important
                        </button>
                    </div>

                    <!-- Priority Level (only show if important) -->
                    <div x-show="currentTask.is_important">
                        <label class="text-sm text-gray-600 mb-2 block font-medium">Priority Level</label>
                        <div class="flex gap-2">
                            <button @click="currentTask.prioritas = 'rendah'; updateTaskPriorityLevel()"
                                :class="currentTask.prioritas === 'rendah' ? 'bg-green-500 text-white' : 'bg-gray-100'"
                                class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                Rendah
                            </button>
                            <button @click="currentTask.prioritas = 'sedang'; updateTaskPriorityLevel()"
                                :class="currentTask.prioritas === 'sedang' ? 'bg-yellow-500 text-white' : 'bg-gray-100'"
                                class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                Sedang
                            </button>
                            <button @click="currentTask.prioritas = 'tinggi'; updateTaskPriorityLevel()"
                                :class="currentTask.prioritas === 'tinggi' ? 'bg-red-500 text-white' : 'bg-gray-100'"
                                class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                Tinggi
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Assignee Update -->
                <div>
                    <label class="text-sm text-gray-600 mb-2 block font-medium">Assigned To</label>
                    <select x-model="currentTask.assigned_to"
                        @change="updateTaskField('assigned_to', currentTask.assigned_to)"
                        class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <option value="">Unassigned</option>
                        @foreach($teamMembers ?? [] as $member)
                        <option value="{{ $member->nama ?? $member->id }}">{{ $member->nama ?? 'User' }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Description -->
                <div>
                    <label class="text-sm text-gray-600 mb-2 block font-medium">Description</label>
                    <textarea x-model="currentTask.deskripsi"
                        @blur="updateTaskDescription()"
                        class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500"
                        rows="4"
                        placeholder="Add a description..."></textarea>
                </div>

                <!-- Deadline -->
                <div>
                    <label class="text-sm text-gray-600 mb-2 block font-medium">Deadline</label>
                    <input type="date" x-model="currentTask.deadline"
                        @change="updateTaskField('deadline', currentTask.deadline)"
                        class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Approval Section (Admin only, if status is review) -->
                <div x-show="currentTask.status === 'review'"
                    x-transition
                    class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <label class="text-sm text-gray-700 mb-3 block font-semibold">
                        <i class="fas fa-check-circle mr-2"></i>Approval Required
                    </label>
                    <div x-show="currentTask.approval_status === 'pending'" class="space-y-2">
                        <p class="text-xs text-gray-600 mb-2">Task menunggu approval admin. Approve untuk complete, Reject untuk kembali ke in progress.</p>
                        @if(Auth::user()->role === 'admin')
                        <div class="flex gap-2">
                            <button @click="approveTask('approved')"
                                class="flex-1 px-3 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700">
                                <i class="fas fa-check mr-1"></i> Approve
                            </button>
                            <button @click="approveTask('rejected')"
                                class="flex-1 px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700">
                                <i class="fas fa-times mr-1"></i> Reject
                            </button>
                        </div>
                        @endif
                    </div>
                    <div x-show="currentTask.approval_status === 'approved'" class="text-xs text-green-700">
                        <i class="fas fa-check-circle mr-1"></i> Approved
                        <span x-show="currentTask.approved_by">by <span x-text="currentTask.approved_by"></span></span>
                    </div>
                    <div x-show="currentTask.approval_status === 'rejected'" class="text-xs text-red-700">
                        <i class="fas fa-times-circle mr-1"></i> Rejected
                    </div>
                </div>

                <!-- Attachments -->
                <div>
                    <label class="text-sm text-gray-600 mb-2 block font-medium">Attachments</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-indigo-500 cursor-pointer transition-colors">
                        <input type="file" class="hidden" id="file-upload" multiple>
                        <label for="file-upload" class="cursor-pointer">
                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                            <p class="text-sm text-gray-600">Click to upload or drag and drop</p>
                            <p class="text-xs text-gray-500 mt-1">PNG, JPG, PDF up to 10MB</p>
                        </label>
                    </div>
                </div>

                <!-- Comments Section -->
                <div>
                    <label class="text-sm text-gray-600 mb-3 block font-medium">Comments</label>

                    <!-- Comment List -->
                    <div class="space-y-3 mb-4 max-h-64 overflow-y-auto">
                        <template x-for="comment in currentTask.comments" :key="comment.id">
                            <div class="flex gap-3">
                                <div class="w-8 h-8 rounded-full bg-indigo-500 flex-shrink-0 flex items-center justify-center text-white text-xs font-medium">
                                    <span x-text="comment.user.charAt(0)"></span>
                                </div>
                                <div class="flex-1">
                                    <div class="bg-gray-50 rounded-lg p-3">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-sm font-medium" x-text="comment.user"></span>
                                            <span class="text-xs text-gray-500" x-text="comment.time"></span>
                                        </div>
                                        <p class="text-sm text-gray-700" x-text="comment.text"></p>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Add Comment -->
                    <div class="flex gap-2">
                        <input type="text" x-model="newComment"
                            @keydown.enter="addComment()"
                            placeholder="Add a comment..."
                            class="flex-1 px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
                        <button @click="addComment()"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700">
                            Send
                        </button>
                    </div>
                </div>

                <!-- Activity Log -->
                <div>
                    <label class="text-sm text-gray-600 mb-3 block font-medium">Activity</label>
                    <div class="space-y-2 text-xs text-gray-500">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-clock"></i>
                            <span>Created 2 days ago by John Doe</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-edit"></i>
                            <span>Status changed to In Progress by Jane Smith</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-comment"></i>
                            <span>Comment added by Mike Johnson</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Overlay untuk sidebar -->
    <div x-show="showTaskDetail"
        @click="closeTaskDetail()"
        class="fixed inset-0 bg-black bg-opacity-50 z-40"
        style="display: none;"></div>

    <!-- Quick Add Task Modal -->
    <div id="addTaskModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between rounded-t-xl">
                <h2 class="text-xl font-bold text-gray-900">Tambah Task Baru</h2>
                <button @click="closeAddTaskModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form action="{{ route('task.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="status" id="task-status" value="pending">

                <!-- Task Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Task *</label>
                    <input type="text" name="judul_tugas" required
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
                        <select name="prioritas" required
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
                            <option value="{{ $member->nama ?? $member->id }}">{{ $member->nama ?? 'User' }}</option>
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
                    <button type="button" @click="closeAddTaskModal()"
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

    <!-- Close modal when clicking outside -->
    <script>
        document.getElementById('addTaskModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                document.querySelector('[x-data="kanbanBoard()"]').__x.$data.closeAddTaskModal();
            }
        });

        // Close modal on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('addTaskModal');
                if (modal && !modal.classList.contains('hidden')) {
                    document.querySelector('[x-data="kanbanBoard()"]').__x.$data.closeAddTaskModal();
                }
            }
        });
    </script>

</div>

<script>
    function kanbanBoard() {
        return {
            selectedProject: '',
            searchQuery: '',
            selectedTasks: [],
            activeFilters: [],
            showTaskDetail: false,
            currentTask: {
                task_id: null,
                nama_task: '',
                status: '',
                priority: '',
                prioritas: null,
                is_important: false,
                assigned_to: '',
                deskripsi: '',
                deadline: '',
                comments: [],
                files: [],
                approval_status: null
            },
            newComment: '',

            filterTasks() {
                // Implement filtering logic
                const projectId = this.selectedProject;
                const search = this.searchQuery;

                if (projectId || search) {
                    window.location.href = `{{ route('task.kanban') }}?project_id=${projectId}&search=${search}`;
                }
            },

            removeFilter(filterId) {
                this.activeFilters = this.activeFilters.filter(f => f.id !== filterId);
            },

            clearAllFilters() {
                this.activeFilters = [];
                this.selectedProject = '';
                this.searchQuery = '';
                window.location.href = "{{ route('task.kanban') }}";
            },

            handleDragStart(event, taskId) {
                event.dataTransfer.effectAllowed = 'move';
                event.dataTransfer.setData('taskId', taskId);
                event.target.classList.add('opacity-50');
            },

            handleDrop(event, newStatus) {
                event.preventDefault();
                const taskId = event.dataTransfer.getData('taskId');
                this.updateTaskStatus(taskId, newStatus);
            },

            updateTaskStatus(taskId, newStatus) {
                fetch(`/task/${taskId}/update-status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            status: newStatus
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.showNotification('Status updated successfully!', 'success');
                            setTimeout(() => location.reload(), 500);
                        } else {
                            this.showNotification('Failed to update status', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        this.showNotification('Failed to update status', 'error');
                    });
            },

            updateTaskPriority() {
                if (!this.currentTask.task_id) return;
                this.updateTaskField('prioritas', this.currentTask.prioritas);
            },

            updateTaskImportant() {
                if (!this.currentTask.task_id) return;
                this.updateTaskField('is_important', this.currentTask.is_important);
                // Jika tidak important, hapus prioritas
                if (!this.currentTask.is_important) {
                    this.currentTask.prioritas = null;
                    this.updateTaskField('prioritas', null);
                }
            },

            updateTaskPriorityLevel() {
                if (!this.currentTask.task_id || !this.currentTask.is_important) return;
                this.updateTaskField('prioritas', this.currentTask.prioritas);
            },

            updateTaskField(field, value) {
                if (!this.currentTask.task_id) return;

                fetch(`/task/${this.currentTask.task_id}/update-field`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            field: field,
                            value: value
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.showNotification('Task updated!', 'success');
                        } else {
                            this.showNotification('Failed to update', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        this.showNotification('Failed to update', 'error');
                    });
            },

            approveTask(status) {
                if (!this.currentTask.task_id || this.currentTask.status !== 'review') return;

                const message = status === 'approved' ?
                    'Approve task ini? Task akan menjadi Complete.' :
                    'Reject task ini? Task akan dikembalikan ke In Progress.';

                if (!confirm(message)) return;

                fetch(`/task/${this.currentTask.task_id}/approve`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            approval_status: status
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.showNotification(data.message, 'success');
                            this.currentTask.approval_status = status;
                            if (status === 'approved') {
                                this.currentTask.status = 'completed';
                            } else {
                                this.currentTask.status = 'in_progress';
                            }
                            this.currentTask.approved_by = '{{ Auth::user()->nama }}';
                            setTimeout(() => location.reload(), 1000);
                        } else {
                            this.showNotification(data.message || 'Failed to approve', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        this.showNotification('Failed to approve', 'error');
                    });
            },

            updateTaskDescription() {
                if (!this.currentTask.task_id) return;

                fetch(`/task/${this.currentTask.task_id}/update-field`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            field: 'deskripsi',
                            value: this.currentTask.deskripsi
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.showNotification('Description updated!', 'success');
                        }
                    });
            },

            updateTaskTitle(taskId, newTitle) {
                fetch(`/task/${taskId}/update-field`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            field: 'nama_task',
                            value: newTitle
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.showNotification('Task title updated!', 'success');
                        } else {
                            this.showNotification('Failed to update title', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        this.showNotification('Failed to update title', 'error');
                    });
            },

            openTaskDetail(taskId) {
                fetch(`/task/${taskId}/detail`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.currentTask = {
                                task_id: data.task.task_id,
                                nama_task: data.task.nama_task,
                                status: data.task.status,
                                is_important: data.task.is_important || false,
                                prioritas: data.task.prioritas || null,
                                assigned_to: data.task.assigned_to || '',
                                deskripsi: data.task.deskripsi || '',
                                deadline: data.task.deadline || '',
                                approval_status: data.task.approval_status || null,
                                comments: data.task.comments || [],
                                files: data.task.files || []
                            };
                            this.showTaskDetail = true;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        this.showNotification('Failed to load task details', 'error');
                    });
            },

            closeTaskDetail() {
                this.showTaskDetail = false;
            },

            editTask(taskId) {
                window.location.href = `/task/${taskId}/edit`;
            },

            duplicateTask(taskId) {
                if (confirm('Duplicate this task?')) {
                    fetch(`/task/${taskId}/duplicate`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    }).then(() => location.reload());
                }
            },

            archiveTask(taskId) {
                if (confirm('Archive this task?')) {
                    // Archive logic
                }
            },

            deleteTask(taskId) {
                if (confirm('Are you sure you want to delete this task?')) {
                    fetch(`/task/${taskId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    }).then(() => location.reload());
                }
            },

            bulkDelete() {
                if (confirm(`Delete ${this.selectedTasks.length} tasks?`)) {
                    fetch('/task/bulk-delete', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                task_ids: this.selectedTasks
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                this.showNotification(data.message, 'success');
                                this.selectedTasks = [];
                                setTimeout(() => location.reload(), 1000);
                            } else {
                                this.showNotification('Failed to delete tasks', 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            this.showNotification('Failed to delete tasks', 'error');
                        });
                }
            },

            addComment() {
                if (!this.newComment.trim() || !this.currentTask.task_id) return;

                // TODO: Implement comment API endpoint
                // For now, add to local state
                this.currentTask.comments.push({
                    id: Date.now(),
                    user: '{{ Auth::user()->nama ?? "You" }}',
                    text: this.newComment,
                    time: 'Just now'
                });
                this.newComment = '';
                this.showNotification('Comment added!', 'success');
            },

            showNotification(message, type) {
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
                setTimeout(() => notification.remove(), 3000);
            },

            openAddTaskModal(status = 'pending') {
                const modal = document.getElementById('addTaskModal');
                if (modal) {
                    const statusInput = modal.querySelector('#task-status');
                    if (statusInput) {
                        statusInput.value = status;
                    }
                    modal.classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                }
            },

            closeAddTaskModal() {
                const modal = document.getElementById('addTaskModal');
                if (modal) {
                    modal.classList.add('hidden');
                    document.body.style.overflow = 'auto';
                }
            }
        }
    }
</script>

@endsection