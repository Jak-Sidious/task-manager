<!-- resources/views/projects/index.blade.php -->
@extends('layouts.app')

@section('title', 'All Projects - Task Manager')

@section('breadcrumb')
    <li class="breadcrumb-item active">Projects</li>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-folder"></i> All Projects</h2>
        <div>
            <a href="{{ route('projects.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> New Project
            </a>
            <a href="{{ route('tasks.index') }}" class="btn btn-primary">
                <i class="fas fa-tasks"></i> Task Board
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @forelse($projects as $project)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-folder text-primary"></i>
                            {{ $project->name }}
                        </h5>

                        @if($project->description)
                            <p class="card-text text-muted">{{ Str::limit($project->description, 100) }}</p>
                        @endif

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-info">
                                {{ $project->tasks_count }} {{ Str::plural('task', $project->tasks_count) }}
                            </span>
                            <small class="text-muted">{{ $project->created_at->diffForHumans() }}</small>
                        </div>
                    </div>

                    <div class="card-footer bg-transparent">
                        <div class="d-flex gap-2">
                            <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger delete-project" data-project-id="{{ $project->id }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
                    <h4>No Projects Yet</h4>
                    <p class="text-muted">Create your first project to get started with task management.</p>
                    <a href="{{ route('projects.create') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Create First Project
                    </a>
                </div>
            </div>
        @endforelse
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Delete project functionality
            $(document).on('click', '.delete-project', function () {
                if (!confirm('Are you sure you want to delete this project? All associated tasks will also be deleted.')) {
                    return;
                }

                const projectId = $(this).data('project-id');

                $.ajax({
                    url: `/projects/${projectId}`,
                    method: 'DELETE',
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr) {
                        alert('Error deleting project: ' + xhr.responseJSON.message);
                    }
                });
            });
        });
    </script>
@endsection