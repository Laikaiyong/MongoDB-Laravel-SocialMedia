<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition(): array
    {
        return [
            'post_id' => Post::factory(),
            'user_id' => User::factory(),
            'parent_id' => null,
            'content' => fake()->sentence(20),
            'likes_count' => fake()->numberBetween(0, 50),
        ];
    }

    public function asReply(Comment $parentComment): static
    {
        return $this->state(function (array $attributes) use ($parentComment) {
            return [
                'post_id' => $parentComment->post_id,
                'parent_id' => $parentComment->_id,
            ];
        });
    }
}
