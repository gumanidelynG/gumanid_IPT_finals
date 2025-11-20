<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition(): array
    {
        return [
            'ticket_id'   => Ticket::factory(),
            'author_name' => $this->faker->name(),
            'body'        => $this->faker->sentence(15),
        ];
    }
}