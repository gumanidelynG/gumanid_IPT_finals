@extends('layouts.app')

@section('content')
<h2 class="mb-3">Projects</h2>

<div class="row g-3">
    @forelse($projects as $project)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $project->name }}</h5>
                    <h6 class="card-subtitle mb-2 text-muted">{{ $project->code }}</h6>
                    <p class="card-text small text-muted">
                        {{ \Illuminate\Support\Str::limit($project->description, 100) }}
                    </p>
                    <span class="badge bg-secondary text-uppercase">{{ $project->status }}</span>
                </div>
                <div class="card-footer bg-white border-top-0">
                    <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-primary">
                        View tickets ({{ $project->tickets_count }})
                    </a>
                </div>
            </div>
        </div>
    @empty
        <p>No projects found.</p>
    @endforelse
</div>
@endsection