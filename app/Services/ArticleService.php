<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Support\Str;

class ArticleService
{
    public function getAll()
    {
        return Article::with(['user', 'tags'])
            ->latest()
            ->paginate(10);
    }

    public function store(array $data)
    {
        $article = Article::create([
            'user_id' => auth()->id(),
            'title' => $data['title'],
            'slug' => Str::slug($data['title']),
            'content' => $data['content'],
            'status' => $data['status'],
            'published_at' => $data['status'] === 'published'
                ? now()
                : null,
        ]);

        if (!empty($data['tags'])) {
            $article->tags()->sync($data['tags']);
        }

        return $article;
    }

    public function show(Article $article)
    {
        return $article->load([
            'user',
            'comments',
            'tags',
            'attachments',
        ]);
    }

    public function update(Article $article, array $data)
    {
        $article->update([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']),
            'content' => $data['content'],
            'status' => $data['status'],
        ]);

        if (isset($data['tags'])) {
            $article->tags()->sync($data['tags']);
        }

        return $article;
    }

    public function delete(Article $article)
    {
        $article->delete();
    }
}