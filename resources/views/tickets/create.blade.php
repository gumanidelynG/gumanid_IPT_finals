@extends('layouts.app')

@section('content')
<h2 class="mb-3">Create Ticket</h2>

<form method="POST" action="{{ route('tickets.store') }}" class="card shadow-sm">
    @csrf
    <div class="card-body row g-3">
        <div class="col-md-6">
            <label class="form-label">Project</label>
            <select name="project_id" class="form-select @error('project_id') is-invalid @enderror">
                <option value="">Select project</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}" @selected(old('project_id') == $project->id)>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
            @error('project_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Reported By</label>
            <input type="text" name="reported_by"
                   class="form-control @error('reported_by') is-invalid @enderror"
                   value="{{ old('reported_by') }}">
            @error('reported_by')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
            <label class="form-label">Title</label>
            <input type="text" name="title"
                   class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title') }}">
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" rows="4"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Priority</label>
            <select name="priority" class="form-select @error('priority') is-invalid @enderror">
                @foreach(['low','medium','high'] as $priority)
                    <option value="{{ $priority }}" @selected(old('priority','medium') == $priority)>
                        {{ ucfirst($priority) }}
                    </option>
                @endforeach
            </select>
            @error('priority')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror">
                @foreach(['open','in_progress','closed'] as $status)
                    <option value="{{ $status }}" @selected(old('status','open') == $status)>
                        {{ ucfirst(str_replace('_',' ',$status)) }}
                    </option>
                @endforeach
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="card-footer d-flex justify-content-between">
        <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button class="btn btn-primary" type="submit">Create Ticket</button>
    </div>
</form>
@endsection