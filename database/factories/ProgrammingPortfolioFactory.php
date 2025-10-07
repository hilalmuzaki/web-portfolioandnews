<?php

namespace Database\Factories;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\ppCategory;
use App\Models\ppProjectType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProgrammingPortfolio>
 */
class ProgrammingPortfolioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        Storage::makeDirectory('thumbnails');

        static $seedImagePaths;
        if (empty($seedImagePaths)) {
            $seedImagePaths = Storage::files('seed_images');
        }

        print_r($seedImagePaths);

        $randomImagePath = fake()->randomElement($seedImagePaths);
        $newFileName = Str::random(20) . '.' . pathinfo($randomImagePath, PATHINFO_EXTENSION);
        Storage::copy($randomImagePath, 'thumbnails/' . $newFileName);

        $thumbnailPath = 'thumbnails/' . $newFileName;

        return [
            'title' => fake()->sentence(fake()->numberBetween(5, 10)) . ' ' . time(),
            'pp_project_types_id' => ppProjectType::inRandomOrder()->first()->id,
            'pp_categories_id' => ppCategory::inRandomOrder()->first()->id,
            'thumbnail' => $thumbnailPath,
            'description' => fake()->paragraph(20),
            'user_id' => User::factory(),
            'view_count' => fake()->numberBetween(100, 25000),
        ];
    }
}
