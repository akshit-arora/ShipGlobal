<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ReleaseTranslation>
 */
class ReleaseTranslationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'locale' => $this->faker->locale(),
            'title' => $this->faker->sentence(),
            'content' => $this->faker->paragraph(),
            'release_id' => \App\Models\Release::factory(),
        ];
    }
}
