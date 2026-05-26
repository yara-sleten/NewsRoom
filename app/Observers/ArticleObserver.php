<?php

namespace App\Observers;

use App\Models\Article;
use Illuminate\Support\Facades\Cache;

class ArticleObserver
{
    public function created(Article $article): void
    {
        Cache::forget('dashboard_stats');
    }

    public function updated(Article $article): void
    {
        Cache::forget('dashboard_stats');
    }

    public function deleted(Article $article): void
    {
        Cache::forget('dashboard_stats');
    }
}