<?php

namespace Database\Factories;

use App\Models\taTopic;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TechArticle>
 */
class TechArticleFactory extends Factory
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
            'ta_topics_id' => taTopic::inRandomOrder()->first()->id,
            'thumbnail' => $thumbnailPath,
            'srcThumbnail' => fake()->sentence(fake()->numberBetween(5, 10)) . ' ' . time(),
            'content1' => fake()->paragraph(20),
            'content2' => fake()->paragraph(20),
            'content3' => fake()->paragraph(20),
            'user_id' => User::factory(),
            'view_count' => fake()->numberBetween(100, 25000),
        ];
    }
}
