@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="mb-0">{{ $ticket->title }}</h2>
        <div class="small text-muted">
            Project: {{ $ticket->project->name }} •
            Priority: <span class="badge bg-info text-dark">{{ $ticket->priority }}</span> •
            Status: <span class="badge bg-secondary">{{ $ticket->status }}</span>
        </div>
        <div class="small text-muted mt-1">
            Reported by {{ $ticket->reported_by }} • {{ $ticket->created_at->diffForHumans() }}
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-outline-primary btn-sm">Edit</a>
        <form action="{{ route('tickets.destroy', $ticket) }}" method="POST"
              onsubmit="return confirm('Delete this ticket?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
        </form>
    </div>
</div>

<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <h5>Description</h5>
        <p class="mb-0">{{ $ticket->description }}</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <h5 class="mb-3">Comments ({{ $ticket->comments->count() }})</h5>
        @forelse($ticket->comments as $comment)
            <div class="card mb-2 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $comment->author_name }}</strong>
                        <span class="small text-muted">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="mb-0 mt-2">{{ $comment->body }}</p>
                </div>
            </div>
        @empty
            <p class="text-muted">No comments yet.</p>
        @endforelse
    </div>

    <div class="col-md-6">
        <h5 class="mb-3">Add Comment</h5>
        <form method="POST" action="{{ route('tickets.comments.store', $ticket) }}" class="card shadow-sm">
            @csrf
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Your Name</label>
                    <input type="text" name="author_name"
                           class="form-control @error('author_name') is-invalid @enderror"
                           value="{{ old('author_name') }}">
                    @error('author_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Comment</label>
                    <textarea name="body" rows="3"
                              class="form-control @error('body') is-invalid @enderror">{{ old('body') }}</textarea>
                    @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-primary" type="submit">Post Comment</button>
            </div>
        </form>
    </div>
</div>
@endsection