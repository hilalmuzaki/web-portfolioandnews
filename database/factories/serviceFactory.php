<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\service>
 */
class serviceFactory extends Factory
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

        $randomNumber = fake()->randomFloat(2, 10000, 5000000);

        return [
            'title' => fake()->sentence(fake()->numberBetween(5, 10)) . ' ' . time(),
            'thumbnail' => $thumbnailPath,
            'description' => fake()->paragraph(20),
            'price' => number_format($randomNumber, 2, ',', '.'),
            'user_id' => User::factory(),
            'view_count' => fake()->numberBetween(100, 25000),
        ];
    }
}
