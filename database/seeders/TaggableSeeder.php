<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Tag;

class TaggableSeeder extends Seeder
{
    public function run(): void
    {
        $articles = Article::all();
        $tags = Tag::all();

        foreach ($articles as $article) {

            // اختر 2 إلى 4 tags عشوائية لكل article
            $randomTags = $tags->random(rand(2, 4));

            foreach ($randomTags as $tag) {
                $article->tags()->attach($tag->id);
            }
        }
    }
}
