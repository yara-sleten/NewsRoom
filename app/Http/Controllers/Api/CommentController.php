<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Services\Contracts\CommentServiceInterface;
use Illuminate\Support\Facades\Cache;
use App\Notifications\NewCommentNotification;
use App\Models\Article;

class CommentController extends Controller
{
    public function __construct(
        protected CommentServiceInterface $commentService
    ) {}

    public function store(StoreCommentRequest $request)
    {
        $comment = $this->commentService->store([
            'body' => $request->body,
            'user_id' => auth()->id(),
            'commentable_id' => $request->commentable_id,
            'commentable_type' => $request->commentable_type,
        ]);

        Cache::forget('dashboard_stats');
        $article = Article::find($request->commentable_id);
    $article->user->notify(new NewCommentNotification());

        return response()->json($comment, 201);
    }

    public function update(StoreCommentRequest $request, Comment $comment)
    {
        $comment = $this->commentService->update(
            $comment,
            $request->validated()
        );

        Cache::forget('dashboard_stats');
        return response()->json($comment);
    }

    public function destroy(Comment $comment)
    {
        $this->commentService->delete($comment);

        Cache::forget('dashboard_stats');
        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}