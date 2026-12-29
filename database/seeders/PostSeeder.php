<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $categories = Category::all();

        // 4 posts for every user, in random categories.
        foreach ($users as $user) {
            Post::factory(4)->create([
                'user_id' => $user->id,
                'category_id' => fn () => $categories->random()->id,
            ]);
        }

        // 0 to 4 comments on every published post.
        Post::published()->get()->each(function (Post $post) use ($users) {
            Comment::factory(rand(0, 4))->create([
                'post_id' => $post->id,
                'user_id' => fn () => $users->random()->id,
            ]);
        });
    }
}
