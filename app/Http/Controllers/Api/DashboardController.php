<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $data = Cache::remember('dashboard_stats', 60, function () {
         Log::info('CACHE MISS - building data');
        
            return [
                'articles' => Article::count(),
                'comments' => Comment::count(),
                'users' => User::count(),
                'top_tags' => Tag::withCount('articles')
                    ->orderByDesc('articles_count')
                    ->take(5)
                    ->get(),
            ];

        });

        return response()->json($data);
    }
}
