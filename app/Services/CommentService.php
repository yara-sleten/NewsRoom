<?php

namespace App\Services;

use App\Models\Comment;
use App\Services\Contracts\CommentServiceInterface;

class CommentService implements CommentServiceInterface
{
    public function store(array $data)
    {
        return Comment::create($data);
    }

    public function update($comment, array $data)
    {
        $comment->update($data);

        return $comment;
    }

    public function delete($comment)
    {
        return $comment->delete();
    }
}