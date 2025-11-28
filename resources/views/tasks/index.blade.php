<!-- resources/views/tasks/index.blade.php -->
@extends('layouts.app')

@section('title', 'Task Dashboard - Task Manager')

@section('breadcrumb')
    <li class="breadcrumb-item active">Tasks</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-4">
            <!-- Project Selection -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5><i class="fas fa-folder"></i> Projects</h5>
                </div>
                <div class="card-body">
                    <select class="form-select mb-3" id="projectSelect">
                        <option value="">All Projects</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>

                    <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#projectModal">
                        <i class="fas fa-plus"></i> New Project
                    </button>
                </div>
            </div>

            <!-- Add Task Form -->
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-plus"></i> Add Task</h5>
                </div>
                <div class="card-body">
                    <form id="taskForm">
                        <div class="mb-3">
                            <label class="form-label">Task Name</label>
                            <input type="text" class="form-control" id="taskName" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Priority</label>
                            <select class="form-select" id="taskPriority" required>
                                <option value="high">High Priority</option>
                                <option value="medium" selected>Medium Priority</option>
                                <option value="low">Low Priority</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Project</label>
                            <select class="form-select" id="taskProject" required>
                                <option value="">Select Project</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-plus"></i> Add Task
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <!-- Tasks List -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5><i class="fas fa-list"></i> Tasks</h5>
                    <small class="text-muted">Drag to reorder by priority</small>
                </div>
                <div class="card-body">
                    <div id="tasksList">
                        @if($projects->sum(fn($p) => $p->tasks->count()) === 0)
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-tasks fa-3x mb-3"></i>
                                <p>No tasks yet. Create your first task!</p>
                            </div>
                        @else
                            @foreach($projects as $project)
                                @if($project->tasks->count() > 0)
                                    <div class="project-section mb-4" data-project-id="{{ $project->id }}">
                                        <h6 class="text-primary mb-3">
                                            <i class="fas fa-folder"></i> {{ $project->name }}
                                        </h6>
                                        <div class="sortable-list" data-project-id="{{ $project->id }}">
                                            @foreach($project->tasks as $task)
                                                <div class="task-item card mb-2 priority-{{ $task->priority }}"
                                                    data-task-id="{{ $task->id }}">
                                                    <div class="card-body py-2">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <strong>{{ $task->name }}</strong>
                                                                <span
                                                                    class="badge bg-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'success') }} ms-2">
                                                                    {{ ucfirst($task->priority) }}
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <button class="btn btn-sm btn-outline-primary edit-task"
                                                                    data-task-id="{{ $task->id }}" data-task-name="{{ $task->name }}"
                                                                    data-task-priority="{{ $task->priority }}">
                                                                    <i class="fas fa-edit"></i>
                                                                </button>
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
                                    </div>
                                @endif
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Project Modal -->
    <div class="modal fade" id="projectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="projectForm">
                    <div class="modal-header">
                        <h5 class="modal-title">New Project</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Project Name</label>
                            <input type="text" class="form-control" id="projectName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description (Optional)</label>
                            <textarea class="form-control" id="projectDescription" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Project</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Task Modal -->
    <div class="modal fade" id="editTaskModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editTaskForm">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Task</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="editTaskId">
                        <div class="mb-3">
                            <label class="form-label">Task Name</label>
                            <input type="text" class="form-control" id="editTaskName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Priority</label>
                            <select class="form-select" id="editTaskPriority" required>
                                <option value="high">High Priority</option>
                                <option value="medium">Medium Priority</option>
                                <option value="low">Low Priority</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Task</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Initialize sortable for existing lists
            initializeSortable();

            // Project creation
            $('#projectForm').on('submit', function (e) {
                e.preventDefault();

                $.ajax({
                    url: '/projects',
                    method: 'POST',
                    data: {
                        name: $('#projectName').val(),
                        description: $('#projectDescription').val()
                    },
                    success: function (response) {
                        location.reload(); // Simple reload for demo
                    },
                    error: function (xhr) {
                        alert('Error creating project: ' + xhr.responseJSON.message);
                    }
                });
            });

            // Task creation
            $('#taskForm').on('submit', function (e) {
                e.preventDefault();

                $.ajax({
                    url: '/tasks',
                    method: 'POST',
                    data: {
                        name: $('#taskName').val(),
                        priority: $('#taskPriority').val(),
                        project_id: $('#taskProject').val()
                    },
                    success: function (response) {
                        location.reload(); // Simple reload for demo
                    },
                    error: function (xhr) {
                        alert('Error creating task: ' + xhr.responseJSON.message);
                    }
                });
            });

            // Edit task
            $(document).on('click', '.edit-task', function () {
                const taskId = $(this).data('task-id');
                const taskName = $(this).data('task-name');
                const taskPriority = $(this).data('task-priority');

                $('#editTaskId').val(taskId);
                $('#editTaskName').val(taskName);
                $('#editTaskPriority').val(taskPriority);

                $('#editTaskModal').modal('show');
            });

            // Update task
            $('#editTaskForm').on('submit', function (e) {
                e.preventDefault();

                const taskId = $('#editTaskId').val();

                $.ajax({
                    url: `/tasks/${taskId}`,
                    method: 'PUT',
                    data: {
                        name: $('#editTaskName').val(),
                        priority: $('#editTaskPriority').val()
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr) {
                        alert('Error updating task: ' + xhr.responseJSON.message);
                    }
                });
            });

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

            // Project filter
            $('#projectSelect').on('change', function () {
                const projectId = $(this).val();

                if (projectId === '') {
                    $('.project-section').show();
                } else {
                    $('.project-section').hide();
                    $(`.project-section[data-project-id="${projectId}"]`).show();
                }
            });

            function initializeSortable() {
                $('.sortable-list').each(function () {
                    new Sortable(this, {
                        animation: 150,
                        ghostClass: 'sortable-ghost',
                        onEnd: function (evt) {
                            const taskIds = Array.from(evt.to.children).map(el => el.dataset.taskId);

                            $.ajax({
                                url: '/tasks/reorder',
                                method: 'POST',
                                data: { tasks: taskIds },
                                success: function (response) {
                                    console.log('Tasks reordered successfully');
                                },
                                error: function (xhr) {
                                    console.error('Error reordering tasks:', xhr);
                                }
                            });
                        }
                    });
                });
            }
        });
    </script>
@endsection