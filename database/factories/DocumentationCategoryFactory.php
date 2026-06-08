<?php

namespace Database\Factories;

use App\Models\DocumentationCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<DocumentationCategory> */
class DocumentationCategoryFactory extends Factory
{
    protected $model = DocumentationCategory::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => ucwords($name),
            'slug' => str($name)->slug()->toString(),
            'description' => fake()->sentence(),
            'sort_order' => fake()->numberBetween(1, 20),
            'is_active' => true,
        ];
    }
}
