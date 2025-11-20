@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Tickets</h2>
    <a href="{{ route('tickets.create') }}" class="btn btn-primary">Create Ticket</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <select name="project_id" class="form-select">
            <option value="">Filter by project</option>
            @foreach($projects as $project)
                <option value="{{ $project->id }}" @selected(request('project_id') == $project->id)>
                    {{ $project->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Filter by status</option>
            @foreach(['open', 'in_progress', 'closed'] as $status)
                <option value="{{ $status }}" @selected(request('status') == $status)>
                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <button class="btn btn-outline-secondary w-100" type="submit">Apply Filters</button>
    </div>
</form>

@if($tickets->isEmpty())
    <p class="text-muted">No tickets found.</p>
@else
    <div class="table-responsive shadow-sm">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Project</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Reported By</th>
                    <th>Created</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @foreach($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->title }}</td>
                    <td>{{ $ticket->project->name }}</td>
                    <td><span class="badge bg-info text-dark">{{ $ticket->priority }}</span></td>
                    <td><span class="badge bg-secondary">{{ $ticket->status }}</span></td>
                    <td>{{ $ticket->reported_by }}</td>
                    <td class="small text-muted">{{ $ticket->created_at->diffForHumans() }}</td>
                    <td class="text-end">
                        <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-outline-primary">
                            View
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $tickets->links() }}
    </div>
@endif
@endsection