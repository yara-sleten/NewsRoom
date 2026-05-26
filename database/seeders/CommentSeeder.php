<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        $users = DB::table('users')->get();
        $articles = DB::table('articles')->get();

        foreach ($articles as $article) {

            $commentsCount = rand(2, 5);

            for ($i = 0; $i < $commentsCount; $i++) {

                $user = $users->random();

                DB::table('comments')->insert([
                    'user_id' => $user->id,

                    'commentable_id' => $article->id,
                    'commentable_type' => 'App\Models\Article',

                    'body' => 'Comment ' . ($i + 1) . ' on article #' . $article->id,

                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
