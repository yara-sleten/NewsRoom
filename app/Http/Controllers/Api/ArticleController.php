<?php

namespace App\Http\Controllers\Api;

use App\Models\Article;
use App\Services\ArticleService;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Http\Resources\V1\ArticleResource;
use App\Http\Resources\V2\ArticleResource as V2ArticleResource;

use App\Jobs\SendArticleNotificationJob;
use Illuminate\Support\Facades\Cache;

class ArticleController extends Controller
{
    public function __construct(
        protected ArticleService $articleService
    ) {}

    public function index()
    {
         return ArticleResource::collection(
        $this->articleService->getAll()
    );
    }
    public function indexV2()
{
    return V2ArticleResource::collection(
        $this->articleService->getAll()
    );
}
    public function store(StoreArticleRequest $request)
    {
        $article = $this->articleService
            ->store($request->validated());
            
        Cache::forget('dashboard_stats');
        SendArticleNotificationJob::dispatch();
        event(new \App\Events\ArticlePublished($article));
        return response()->json([
            'message' => 'Article created successfully',
            'article' => $article,
        ], 201);
    }

    public function show(Article $article)
    {
        return response()->json(
            $this->articleService->show($article)
        );
    }

    public function update(
        UpdateArticleRequest $request,
        Article $article
    ) {
         $this->authorize('update', $article);
         
        $article = $this->articleService
            ->update($article, $request->validated());

        Cache::forget('dashboard_stats');
        return response()->json([
            'message' => 'Article updated successfully',
            'article' => $article,
        ]);
    }

    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);
        $this->articleService->delete($article);

        Cache::forget('dashboard_stats');
        
        return response()->json([
            'message' => 'Article deleted successfully',
        ]);
    }
}