<!-- resources/views/projects/show.blade.php -->
@extends('layouts.app')

@section('title', $project->name . ' - Task Manager')


@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('projects.index') }}" class="text-decoration-none">Projects</a>
    </li>
    <li class="breadcrumb-item active">{{ $project->name }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-folder text-primary"></i> {{ $project->name }}</h4>
                    <div>
                        <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i> Edit Project
                        </a>
                        <a href="{{ route('projects.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if ($project->description)
                        <div class="mb-4">
                            <h6 class="text-muted">Description:</h6>
                            <p>{{ $project->description }}</p>
                        </div>
                    @endif

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="card-title text-primary">{{ $project->tasks->count() }}</h5>
                                    <p class="card-text">Total Tasks</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="card-title text-info">{{ $project->created_at->format('M d, Y') }}</h5>
                                    <p class="card-text">Created Date</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5><i class="fas fa-tasks"></i> Project Tasks</h5>
                        <a href="{{ route('tasks.create') }}?project_id={{ $project->id }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus"></i> Add Task
                        </a>
                    </div>

                    @if ($project->tasks->count() > 0)
                        <div class="task-list">
                            @foreach (['high', 'medium', 'low'] as $priority)
                                @php
                                    $priorityTasks = $project->tasks
                                        ->where('priority', $priority)
                                        ->sortBy('sort_order');
                                @endphp

                                @if ($priorityTasks->count() > 0)
                                    <div class="mb-4">
                                        <h6
                                            class="text-{{ $priority === 'high' ? 'danger' : ($priority === 'medium' ? 'warning' : 'success') }}">
                                            <i
                                                class="fas fa-{{ $priority === 'high' ? 'exclamation-circle' : ($priority === 'medium' ? 'minus-circle' : 'check-circle') }}"></i>
                                            {{ ucfirst($priority) }} Priority ({{ $priorityTasks->count() }})
                                        </h6>

                                        @foreach ($priorityTasks as $task)
                                            <div
                                                class="card mb-2 border-{{ $priority === 'high' ? 'danger' : ($priority === 'medium' ? 'warning' : 'success') }}">
                                                <div class="card-body py-2">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <strong>{{ $task->name }}</strong>
                                                            <small class="text-muted ms-2">
                                                                Created {{ $task->created_at->diffForHumans() }}
                                                            </small>
                                                        </div>
                                                        <div>
                                                            <a href="{{ route('tasks.edit', $task) }}"
                                                                class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <button class="btn btn-sm btn-outline-danger delete-task"
                                                                data-task-id="{{ $task->id }}">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No tasks in this project yet.</p>
                            <a href="{{ route('tasks.create') }}?project_id={{ $project->id }}" class="btn btn-success">
                                <i class="fas fa-plus"></i> Create First Task
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Priority Distribution -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6><i class="fas fa-chart-pie"></i> Task Priority Distribution</h6>
                </div>
                <div class="card-body">
                    @php
                        $highCount = $project->tasks->where('priority', 'high')->count();
                        $mediumCount = $project->tasks->where('priority', 'medium')->count();
                        $lowCount = $project->tasks->where('priority', 'low')->count();
                        $total = $project->tasks->count();
                    @endphp

                    @if ($total > 0)
                        <div class="mb-2">
                            <div class="d-flex justify-content-between">
                                <span class="text-danger">High Priority</span>
                                <span>{{ $highCount }}</span>
                            </div>
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar bg-danger" style="width: {{ ($highCount / $total) * 100 }}%">
                                </div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <div class="d-flex justify-content-between">
                                <span class="text-warning">Medium Priority</span>
                                <span>{{ $mediumCount }}</span>
                            </div>
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar bg-warning" style="width: {{ ($mediumCount / $total) * 100 }}%">
                                </div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <div class="d-flex justify-content-between">
                                <span class="text-success">Low Priority</span>
                                <span>{{ $lowCount }}</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success" style="width: {{ ($lowCount / $total) * 100 }}%">
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="text-muted text-center">No tasks to analyze</p>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h6><i class="fas fa-bolt"></i> Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('tasks.create') }}?project_id={{ $project->id }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> Add Task
                        </a>
                        <a href="{{ route('tasks.index') }}" class="btn btn-primary">
                            <i class="fas fa-tasks"></i> Task Board
                        </a>
                        <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-primary">
                            <i class="fas fa-edit"></i> Edit Project
                        </a>
                        <button class="btn btn-outline-danger delete-project" data-project-id="{{ $project->id }}">
                            <i class="fas fa-trash"></i> Delete Project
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
                        location.reload();
                    },
                    error: function (xhr) {
                        alert('Error deleting task: ' + xhr.responseJSON.message);
                    }
                });
            });

            // Delete project
            $(document).on('click', '.delete-project', function () {
                if (!confirm(
                    'Are you sure you want to delete this project? All associated tasks will also be deleted.'
                )) {
                    return;
                }

                const projectId = $(this).data('project-id');

                $.ajax({
                    url: `/projects/${projectId}`,
                    method: 'DELETE',
                    success: function (response) {
                        window.location.href = '/projects';
                    },
                    error: function (xhr) {
                        alert('Error deleting project: ' + xhr.responseJSON.message);
                    }
                });
            });
        });
    </script>
@endsection