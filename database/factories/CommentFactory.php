<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    protected $model = Comment::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(), // Zakładamy, że masz fabrykę dla User
            'post_id' => Post::factory(), // Zakładamy, że masz fabrykę dla Post
            'content' => $this->faker->text(200), // Przykładowa treść komentarza
        ];
    }
}
