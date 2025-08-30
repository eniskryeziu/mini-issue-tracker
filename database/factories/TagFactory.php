<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tag>
 */
class TagFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tagNames = [
            'Frontend',
            'Backend',
            'API',
            'Bug',
            'Feature',
            'Enhancement',
            'UI',
            'UX',
            'Database',
            'Testing',
            'DevOps',
            'Critical',
            'Security',
            'Performance',
            'Documentation',
            'Research',
            'Refactor',
            'Design'
        ];

        return [
            'name' => $this->faker->unique()->randomElement($tagNames),
            'color' => $this->faker->hexColor,
        ];
    }
}
