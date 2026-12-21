<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // Create 20 posts
        Post::factory(20)->create()->each(function ($post) {

            // Create 3 comments for each post
            Comment::factory(3)->create([
                'post_id' => $post->id,
            ]);

        });
    }
}
