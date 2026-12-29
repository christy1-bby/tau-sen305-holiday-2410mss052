<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    private const TITLES = [
        'Five study habits that actually work',
        'How to prepare for your first week at university',
        'Getting started with Laravel as a beginner',
        'Simple ways to save money as a student',
        'Why sleep matters more than you think',
        'Eating healthy on a small budget',
        'Staying focused while studying at home',
        'What I learned from my first coding project',
        'Easy exercises you can do in your room',
        'How to write a good CV as a fresh graduate',
        'Understanding REST APIs in plain English',
        'Tips for managing your time during exams',
        'Building healthy friendships on campus',
        'Why every student should learn to code',
        'Football season: what to watch this month',
        'Making the most of the holiday break',
        'How to stay productive without burning out',
        'Five free tools every student should know',
        'Learning from mistakes in my first year',
        'Simple meals you can cook in twenty minutes',
    ];

    private const PARAGRAPHS = [
        'Starting something new is never easy, but every expert was once a beginner. The key is to take small steps every day and stay patient with yourself.',
        'Consistency matters more than intensity. Thirty minutes of focused effort each day will take you much further than one long session once a week.',
        'Many people wait until they feel ready before they begin. In reality, confidence comes from doing the work, not from thinking about it.',
        'It helps to write down your goals and break them into smaller tasks. Crossing off a finished task gives you a real sense of progress.',
        'Do not be afraid to ask for help. Friends, lecturers and online communities are often happy to share what they know.',
        'Take regular breaks so your mind can rest. A short walk or a glass of water can make it easier to focus when you return.',
        'Mistakes are part of learning. When something goes wrong, look at what happened, adjust your approach and try again.',
        'Plan your week in advance so you know what to expect. A simple timetable can save you a lot of stress.',
        'Small savings add up over time. Even setting aside a little each week can build a useful cushion for the future.',
        'Surround yourself with people who encourage you. Good company can make hard work feel lighter and more enjoyable.',
        'There are many free resources online, from videos to documentation. Choose one or two good ones and follow them all the way through.',
        'At the end of the day, share what you have learned. Explaining an idea to someone else is one of the best ways to understand it yourself.',
    ];

    public function definition(): array
    {
        $title = fake()->randomElement(self::TITLES);
        $status = fake()->randomElement(['published', 'published', 'published', 'draft']);

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::lower(Str::random(5)),
            'body' => implode("\n\n", fake()->randomElements(self::PARAGRAPHS, 3)),
            'status' => $status,
            'published_at' => $status === 'published'
                ? fake()->dateTimeBetween('-3 months', '-1 day')
                : null,
        ];
    }
}
