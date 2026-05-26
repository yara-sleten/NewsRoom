<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $users = DB::table('users')->get();

        foreach ($users as $user) {

            for ($i = 1; $i <= 5; $i++) {

                $title = "Article $i by {$user->name}";

                DB::table('articles')->insert([
                    'user_id' => $user->id,
                    'title' => $title,
                    'slug' => Str::slug($title . '-' . uniqid()),
                    'content' => 'This is a sample content for ' . $title . '. Lorem ipsum dolor sit amet.',
                    'status' => $this->randomStatus(),
                    'published_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    private function randomStatus(): string
    {
        $statuses = ['draft', 'published', 'archived'];
        return $statuses[array_rand($statuses)];
    }
}
