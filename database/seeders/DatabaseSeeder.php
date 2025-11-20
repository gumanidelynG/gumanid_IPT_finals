<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Ticket;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create 5 projects, each with tickets and comments
        Project::factory(5)
            ->has(
                Ticket::factory(6)
                    ->has(Comment::factory(3))
            )
            ->create();
    }
}