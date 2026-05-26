<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttachmentSeeder extends Seeder
{
    public function run(): void
    {
        $articles = DB::table('articles')->get();
        $comments = DB::table('comments')->get();

        /**
         * 🔹 Attachments for Articles
         */
        foreach ($articles as $article) {

            // 1–3 ملفات لكل مقال
            $count = rand(1, 3);

            for ($i = 1; $i <= $count; $i++) {

                DB::table('attachments')->insert([
                    'attachable_id' => $article->id,
                    'attachable_type' => 'App\Models\Article',

                    'file_name' => "article_{$article->id}_file_{$i}.jpg",
                    'file_path' => "uploads/articles/article_{$article->id}_file_{$i}.jpg",
                    'file_type' => 'image/jpeg',
                    'file_size' => rand(100000, 2000000),

                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        /**
         * 🔹 Attachments for Comments
         */
        foreach ($comments as $comment) {

            // 0–1 ملف لكل تعليق
            if (rand(0, 1)) {

                DB::table('attachments')->insert([
                    'attachable_id' => $comment->id,
                    'attachable_type' => 'App\Models\Comment',

                    'file_name' => "comment_{$comment->id}_file.jpg",
                    'file_path' => "uploads/comments/comment_{$comment->id}.jpg",
                    'file_type' => 'image/jpeg',
                    'file_size' => rand(50000, 1000000),

                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
