<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Company>
 */
class CompanyVersionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $companyId = Company::inRandomOrder()->first()->id;

        return [
            'versionable_id' => $companyId,
            'versionable_type' => Company::class,
            'data' => [
                'name' => $this->faker->company(),
                'address' => $this->faker->address(),
                'edrpou' => (string) $this->faker->numberBetween(1000000, 100000000),
            ],
            'version' => fake()->unique()->numberBetween(1, 100000),
            'created_at' => now(),
        ];
    }
}
