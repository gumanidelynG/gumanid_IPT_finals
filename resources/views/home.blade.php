@extends('layouts.app')

@section('content')
<div class="row align-items-center">
    <div class="col-md-6 mb-4 mb-md-0">
        <h1 class="display-5 fw-bold mb-3">Simple Ticketing System</h1>
        <p class="lead text-muted">
            Track issues across projects, prioritize work, and keep a history of comments all in one place.
        </p>
        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('tickets.index') }}" class="btn btn-primary btn-lg">
                View Tickets
            </a>
            <a href="{{ route('tickets.create') }}" class="btn btn-outline-light btn-lg border">
                Create Ticket
            </a>
        </div>
    </div>
    <div class="col-md-6 mt-4 mt-md-0">
        <div class="mb-3 text-center">
            <img src="https://images.pexels.com/photos/1181671/pexels-photo-1181671.jpeg?auto=compress&cs=tinysrgb&w=800" 
                 alt="Team collaborating around tickets" 
                 class="img-fluid rounded-4 shadow-soft border">
        </div>
        <div class="row g-3">
            <div class="col-4">
                <div class="card text-center shadow-soft highlight-card">
                    <div class="card-body">
                        <div class="text-uppercase small opacity-75">Projects</div>
                        <div class="h3 mb-0">{{ $projectCount }}</div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card text-center shadow-soft">
                    <div class="card-body">
                        <div class="text-muted small">Tickets</div>
                        <div class="h3 mb-1">{{ $ticketCount }}</div>
                        <span class="badge badge-pill bg-info text-dark">Activity</span>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card text-center shadow-soft">
                    <div class="card-body">
                        <div class="text-muted small">Open</div>
                        <div class="h3 mb-1">{{ $openTickets }}</div>
                        <span class="badge badge-pill badge-status-open">Open tickets</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection