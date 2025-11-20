<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Ticket;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'author_name' => ['required', 'string', 'max:255'],
            'body'        => ['required', 'string'],
        ]);

        $data['ticket_id'] = $ticket->id;

        Comment::create($data);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Comment added successfully.');
    }
}