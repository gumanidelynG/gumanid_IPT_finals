<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::withCount('tickets')->orderBy('name')->get();

        return view('projects.index', compact('projects'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $project = Project::with('tickets')->findOrFail($id);

        return view('projects.show', compact('project'));
    }

    // We’re not using create/store/edit/update/destroy for projects in this simple version
}