<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Ticket;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show static landing page with some stats.
     */
    public function index()
    {
        $projectCount = Project::count();
        $ticketCount = Ticket::count();
        $openTickets = Ticket::where('status', 'open')->count();

        return view('home', compact('projectCount', 'ticketCount', 'openTickets'));
    }
}