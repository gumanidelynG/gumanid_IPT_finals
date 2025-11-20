<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        return [
            'project_id'  => Project::factory(),
            'title'       => $this->faker->sentence(6),
            'description' => $this->faker->paragraph(),
            'priority'    => $this->faker->randomElement(['low','medium','high']),
            'status'      => $this->faker->randomElement(['open','in_progress','closed']),
            'reported_by' => $this->faker->name(),
        ];
    }
}