<!-- resources/views/projects/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Edit ' . $project->name . ' - Task Manager')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('projects.index') }}" class="text-decoration-none">Projects</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('projects.show', $project) }}" class="text-decoration-none">{{ $project->name }}</a>
    </li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-edit"></i> Edit Project</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('projects.update', $project) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Project Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" value="{{ old('name', $project->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description (Optional)</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                                name="description" rows="4">{{ old('description', $project->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Project
                            </button>
                            <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Project
                            </a>
                            <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-list"></i> All Projects
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection