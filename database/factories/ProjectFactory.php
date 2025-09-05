<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => 1,
            'client_id' => $this->faker->numberBetween(1, 5),
            'name' => $this->faker->name(),
            'description' => $this->faker->text(),
            'status' => $this->faker->randomElement(['ativo', 'planejamento', 'pausado']),
            //'budgeted_hours' => $this->faker->numberBetween(50, 200),
            'billing_type' => 'hourly',
            'hourly_rate' => $this->faker->randomFloat(2, 50, 200),
            'start_date' => $this->faker->date(),
            //'due_date' => $this->faker->date(),
        ];
    }
}
