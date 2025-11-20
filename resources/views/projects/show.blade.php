@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="mb-0">{{ $project->name }}</h2>
        <div class="text-muted small">{{ $project->code }} • {{ $project->status }}</div>
    </div>
    <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary btn-sm">
        Back to Projects
    </a>
</div>

<p class="text-muted">{{ $project->description }}</p>

<h4 class="mt-4">Tickets</h4>
@if($project->tickets->isEmpty())
    <p class="text-muted">No tickets for this project yet.</p>
@else
    <div class="list-group">
        @foreach($project->tickets as $ticket)
            <a href="{{ route('tickets.show', $ticket) }}" class="list-group-item list-group-item-action">
                <div class="d-flex justify-content-between">
                    <div>
                        <strong>{{ $ticket->title }}</strong>
                        <div class="small text-muted">{{ $ticket->status }} • {{ $ticket->priority }}</div>
                    </div>
                    <div class="small text-muted">
                        {{ $ticket->created_at->diffForHumans() }}
                    </div>
                </div>
            </a>
        @endforeach
    </div>
@endif
@endsection