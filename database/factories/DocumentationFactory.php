<?php

namespace Database\Factories;

use App\Enums\DocumentationStatus;
use App\Models\Documentation;
use App\Models\DocumentationCategory;
use App\Models\User;
use App\Support\DocumentationArticleTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Documentation> */
class DocumentationFactory extends Factory
{
    protected $model = Documentation::class;

    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'category_id' => DocumentationCategory::factory(),
            'title' => $title,
            'slug' => str($title)->slug()->toString(),
            'excerpt' => fake()->sentence(12),
            'content' => DocumentationArticleTemplate::build(
                fake()->sentence(),
                fake()->paragraph(),
                fake()->sentences(4),
                fake()->sentences(2),
                fake()->words(3),
                fake()->sentences(2),
                fake()->sentences(2),
                fake()->sentences(2),
            ),
            'status' => DocumentationStatus::Published,
            'sort_order' => fake()->numberBetween(1, 50),
            'created_by' => User::factory(),
            'updated_by' => User::factory(),
            'published_at' => now(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'status' => DocumentationStatus::Draft,
            'published_at' => null,
        ]);
    }
}
