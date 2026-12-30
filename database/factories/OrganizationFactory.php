<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OrganizationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'type' => fake()->randomElement([
                'company',
                'university',
                'government',
                'nonprofit',
                'other',
            ]),

            'description' => fake()->paragraph(),
            'website' => fake()->url(),
            'address' => fake()->address(),
            'status' => 'approved',
        ];
    }
}