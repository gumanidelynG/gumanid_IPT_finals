<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            'name'        => $this->faker->company . ' Project',
            'code'        => strtoupper($this->faker->bothify('PRJ-###')),
            'description' => $this->faker->sentence(12),
            'status'      => $this->faker->randomElement(['active', 'archived']),
        ];
    }
}