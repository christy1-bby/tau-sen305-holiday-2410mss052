<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    private const COMMENTS = [
        'Great post, thank you for sharing!',
        'This was really helpful. I will try these tips.',
        'I like how simple you made this.',
        'Thanks for the advice. It came at the right time.',
        'Interesting read. Could you write more about this topic?',
        'I agree with your points, especially the last one.',
        'Well written and easy to follow.',
        'I learned something new today. Thank you!',
        'This is exactly what I needed to read this week.',
        'Nice one! Looking forward to your next post.',
        'I had never thought about it this way before.',
        'Short, clear and useful. Keep it up!',
    ];

    public function definition(): array
    {
        return [
            'post_id' => Post::factory(),
            'user_id' => User::factory(),
            'body' => fake()->randomElement(self::COMMENTS),
        ];
    }
}
