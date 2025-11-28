<!-- resources/views/tasks/show.blade.php -->
@extends('layouts.app')

@section('title', $task->name . ' - Task Manager')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('projects.show', $task->project) }}" class="text-decoration-none">{{ $task->project->name }}</a>
    </li>
    <li class="breadcrumb-item active">{{ $task->name }}</li>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-task"></i> Task Details</h4>
                    <div>
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <h5 class="mb-3">{{ $task->name }}</h5>

                            <div class="mb-3">
                                <strong>Project:</strong>
                                <a href="{{ route('projects.show', $task->project) }}" class="text-decoration-none">
                                    <i class="fas fa-folder text-primary"></i> {{ $task->project->name }}
                                </a>
                            </div>

                            <div class="mb-3">
                                <strong>Priority:</strong>
                                <span
                                    class="badge bg-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'success') }} ms-2">
                                    <i
                                        class="fas fa-{{ $task->priority === 'high' ? 'exclamation-circle' : ($task->priority === 'medium' ? 'minus-circle' : 'check-circle') }}"></i>
                                    {{ ucfirst($task->priority) }} Priority
                                </span>
                            </div>

                            <div class="mb-3">
                                <strong>Sort Order:</strong>
                                <span class="text-muted">#{{ $task->sort_order }}</span>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">Timeline</h6>
                                    <p class="card-text">
                                        <small class="text-muted">
                                            <strong>Created:</strong><br>
                                            {{ $task->created_at->format('M d, Y \a\t g:i A') }}<br>
                                            ({{ $task->created_at->diffForHumans() }})
                                        </small>
                                    </p>

                                    @if($task->updated_at->ne($task->created_at))
                                        <p class="card-text">
                                            <small class="text-muted">
                                                <strong>Last Updated:</strong><br>
                                                {{ $task->updated_at->format('M d, Y \a\t g:i A') }}<br>
                                                ({{ $task->updated_at->diffForHumans() }})
                                            </small>
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit Task
                        </a>
                        <a href="{{ route('projects.show', $task->project) }}" class="btn btn-outline-primary">
                            <i class="fas fa-folder"></i> View Project
                        </a>
                        <button class="btn btn-outline-danger delete-task" data-task-id="{{ $task->id }}">
                            <i class="fas fa-trash"></i> Delete Task
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Delete task
            $(document).on('click', '.delete-task', function () {
                if (!confirm('Are you sure you want to delete this task?')) return;

                const taskId = $(this).data('task-id');

                $.ajax({
                    url: `/tasks/${taskId}`,
                    method: 'DELETE',
                    success: function (response) {
                        window.location.href = '/';
                    },
                    error: function (xhr) {
                        alert('Error deleting task: ' + xhr.responseJSON.message);
                    }
                });
            });
        });
    </script>
@endsection