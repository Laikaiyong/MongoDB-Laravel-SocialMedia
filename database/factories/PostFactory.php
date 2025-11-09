<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'content' => fake()->paragraphs(3, true),
            'media' => $this->generateRandomMedia(),
            'stats' => [
                'likes_count' => fake()->numberBetween(0, 1000),
                'comments_count' => fake()->numberBetween(0, 50),
                'shares_count' => fake()->numberBetween(0, 20),
            ],
            'tags' => $this->generateRandomTags(),
        ];
    }

    private function generateRandomMedia(): array
    {
        if (fake()->boolean(30)) {
            return [];
        }

        $mediaCount = fake()->numberBetween(1, 3);
        $media = [];

        for ($i = 0; $i < $mediaCount; $i++) {
            $type = fake()->randomElement(['image', 'video']);
            $media[] = [
                'type' => $type,
                'url' => $type === 'image'
                    ? 'https://picsum.photos/' . fake()->numberBetween(300, 800) . '/' . fake()->numberBetween(300, 800)
                    : 'https://www.youtube.com/embed/' . fake()->word(),
                'width' => fake()->numberBetween(300, 1200),
                'height' => fake()->numberBetween(300, 1200),
            ];
        }

        return $media;
    }

    private function generateRandomTags(): array
    {
        if (fake()->boolean(40)) {
            return [];
        }

        $tags = ['laravel', 'mongodb', 'php', 'database', 'development', 'coding', 'webdev', 'programming'];
        return fake()->randomElements($tags, fake()->numberBetween(1, 3));
    }
}
