<?php

namespace Database\Factories;

use App\Models\ReleaseNote;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ReleaseNote> */
class ReleaseNoteFactory extends Factory
{
    protected $model = ReleaseNote::class;

    public function definition(): array
    {
        return [
            'version' => fake()->numerify('#.#.#'),
            'title' => fake()->sentence(3),
            'content' => '<ul><li>'.implode('</li><li>', fake()->sentences(3)).'</li></ul>',
            'release_date' => fake()->dateTimeBetween('-1 year')->format('Y-m-d'),
            'is_published' => true,
            'created_by' => User::factory(),
            'updated_by' => User::factory(),
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }
}
