<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Simple listing of projects (no create/edit to keep it simple)
Route::resource('projects', ProjectController::class)->only(['index', 'show']);

// Full CRUD for tickets
Route::resource('tickets', TicketController::class);

// Add comment to a ticket
Route::post('/tickets/{ticket}/comments', [CommentController::class, 'store'])
    ->name('tickets.comments.store');