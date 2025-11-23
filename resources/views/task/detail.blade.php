@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ $task->nama_task }}</h1>
            <p class="text-gray-600">
                <a href="{{ route('project.show', $task->project->project_id) }}" class="hover:text-indigo-600">
                    {{ $task->project->nama_proyek }}
                </a>
            </p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('task.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
            @if(Auth::user()->role === 'admin' || $task->assigned_to === Auth::user()->nama)
            <a href="{{ route('task.edit', $task->task_id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-edit mr-2"></i> Edit
            </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Task Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Main Details -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-800 mb-4">Detail Tugas</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Deskripsi</p>
                        <p class="text-gray-800">{{ $task->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Status</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $task->status == 'completed' ? 'bg-green-100 text-green-800' : 
                                   ($task->status == 'in_progress' ? 'bg-blue-100 text-blue-800' : 
                                   ($task->status == 'review' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) }}">
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Prioritas</p>
                            @if($task->is_important && $task->prioritas)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $task->prioritas == 'tinggi' ? 'bg-red-100 text-red-800' : 
                                   ($task->prioritas == 'sedang' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                <i class="fas fa-exclamation-circle mr-1"></i> {{ ucfirst($task->prioritas) }}
                            </span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                Not Important
                            </span>
                            @endif
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Ditetapkan Kepada</p>
                            <p class="text-gray-800">{{ $task->assigned_to ?: 'Belum ditetapkan' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Deadline</p>
                            <p class="text-gray-800 {{ \Carbon\Carbon::parse($task->deadline)->isPast() && $task->status != 'completed' ? 'text-red-600 font-semibold' : '' }}">
                                {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                            </p>
                        </div>
                    </div>

                    <!-- Approval Status (if in review) -->
                    @if($task->status === 'review')
                    <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-yellow-800 mb-1">
                                    <i class="fas fa-clock mr-2"></i>Menunggu Approval
                                </p>
                                <p class="text-xs text-yellow-700">Task ini menunggu approval admin. Approve untuk complete, Reject untuk kembali ke in progress.</p>
                            </div>
                            @if(Auth::user()->role === 'admin')
                            <div class="flex gap-2">
                                <button onclick="approveTask('approved')" 
                                        class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700">
                                    <i class="fas fa-check mr-1"></i> Approve
                                </button>
                                <button onclick="approveTask('rejected')" 
                                        class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700">
                                    <i class="fas fa-times mr-1"></i> Reject
                                </button>
                            </div>
                            @endif
                        </div>
                        @if($task->approval_status)
                        <div class="mt-2 text-xs">
                            <span class="text-yellow-700">
                                Status: <strong>{{ ucfirst($task->approval_status) }}</strong>
                                @if($task->approved_by && $task->approver)
                                - by {{ $task->approver->nama }}
                                @endif
                            </span>
                        </div>
                        @endif
                    </div>
                    @endif

                    @if($task->status === 'completed' && $task->approval_status === 'approved')
                    <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-sm font-semibold text-green-800">
                            <i class="fas fa-check-circle mr-2"></i>Approved & Completed
                        </p>
                        @if($task->approver)
                        <p class="text-xs text-green-700 mt-1">
                            Approved by {{ $task->approver->nama }} 
                            @if($task->approved_at)
                            on {{ $task->approved_at->format('d M Y H:i') }}
                            @endif
                        </p>
                        @endif
                    </div>
                    @endif
                    
                    <!-- Progress Bar -->
                    <div class="mt-6">
                        @php
                            $progress = 0;
                            if ($task->status == 'completed') {
                                $progress = 100;
                            } elseif ($task->status == 'in_progress') {
                                $progress = 50;
                            } elseif ($task->status == 'review') {
                                $progress = 90;
                            } elseif ($task->status == 'pending') {
                                $progress = 0;
                            }
                        @endphp
                        <div class="flex justify-between text-sm text-gray-600 mb-1">
                            <span>Progress</span>
                            <span>{{ $progress }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-indigo-600 h-3 rounded-full transition-all duration-300" style="width: {{ $progress }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Files Section -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-800">File Attachments</h3>
                    @if(Auth::user()->role === 'admin' || $task->assigned_to === Auth::user()->nama)
                    <button onclick="document.getElementById('file-upload-input').click()" 
                            class="text-sm bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-lg">
                        <i class="fas fa-upload mr-1"></i> Upload File
                    </button>
                    <input type="file" id="file-upload-input" class="hidden" onchange="uploadFile(this)">
                    @endif
                </div>
                <div class="space-y-2">
                    @forelse($task->files as $file)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                        <div class="flex items-center space-x-3 flex-1">
                            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-file text-indigo-600"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-800 truncate">{{ $file->file_name }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $file->formatted_size ?? number_format($file->file_size / 1024, 2) . ' KB' }}
                                    @if($file->uploader)
                                    • Uploaded by {{ $file->uploader->nama }}
                                    @endif
                                    • {{ $file->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <a href="{{ asset('storage/' . $file->file_path) }}" 
                               target="_blank"
                               class="text-indigo-600 hover:text-indigo-800">
                                <i class="fas fa-download"></i>
                            </a>
                            @if(Auth::user()->role === 'admin' || $file->uploaded_by === Auth::user()->id)
                            <button onclick="deleteFile({{ $file->file_id }})" 
                                    class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash"></i>
                            </button>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-gray-500 py-8">
                        <i class="fas fa-file text-4xl mb-2 text-gray-300"></i>
                        <p>Tidak ada file attachment</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Comments -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-800 mb-4">Komentar</h3>
                <div class="space-y-4 max-h-96 overflow-y-auto">
                    @forelse($task->comments as $comment)
                    <div class="border-l-4 border-indigo-500 pl-4">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-1">
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $comment->user->nama ?? 'User' }}
                                    </p>
                                    <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-gray-600">{{ $comment->content }}</p>
                            </div>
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
                    <form id="comment-form" onsubmit="addComment(event)">
                        @csrf
                        <div class="mb-4">
                            <textarea name="content" rows="3" 
                                      placeholder="Tulis komentar..." 
                                      required
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                        </div>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
                            <i class="fas fa-paper-plane mr-2"></i> Tambah Komentar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Project Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-800 mb-4">Informasi Proyek</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Nama Proyek</p>
                        <a href="{{ route('project.show', $task->project->project_id) }}" 
                           class="font-medium text-indigo-600 hover:text-indigo-800">
                            {{ $task->project->nama_proyek }}
                        </a>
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
                    @if($task->project->tanggal_selesai)
                    <div>
                        <p class="text-sm text-gray-600">Deadline Proyek</p>
                        <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($task->project->tanggal_selesai)->format('d M Y') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Task Dependencies -->
            <!-- Akan ditampilkan setelah CPM PERT dihitung -->

            <!-- Activity Log -->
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
                    @if($task->approved_at)
                    <div class="flex items-center text-sm text-gray-600">
                        <div class="w-2 h-2 bg-purple-500 rounded-full mr-3"></div>
                        <span>Approved</span>
                        <span class="ml-auto text-xs">{{ $task->approved_at->diffForHumans() }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function approveTask(status) {
    const message = status === 'approved' 
        ? 'Approve task ini? Task akan menjadi Complete.'
        : 'Reject task ini? Task akan dikembalikan ke In Progress.';
    
    if (!confirm(message)) {
        return;
    }

    fetch(`/task/{{ $task->task_id }}/approve`, {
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
            alert(data.message);
            location.reload();
        } else {
            alert(data.message || 'Failed to approve task');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to approve task');
    });
}

function uploadFile(input) {
    if (!input.files || !input.files[0]) return;

    const formData = new FormData();
    formData.append('file', input.files[0]);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

    fetch(`/task/{{ $task->task_id }}/upload-file`, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('File berhasil diupload');
            location.reload();
        } else {
            alert(data.message || 'Failed to upload file');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to upload file');
    });
}

function deleteFile(fileId) {
    if (!confirm('Are you sure you want to delete this file?')) {
        return;
    }

    fetch(`/task/{{ $task->task_id }}/file/${fileId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('File berhasil dihapus');
            location.reload();
        } else {
            alert(data.message || 'Failed to delete file');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to delete file');
    });
}

function addComment(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);

    fetch(`/task/{{ $task->task_id }}/comment`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Failed to add comment');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to add comment');
    });
}
</script>
@endsection

