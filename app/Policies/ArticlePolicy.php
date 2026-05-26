<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    public function viewAny(User $user)
{
    return true;
}
    public function view(?User $user, Article $article): bool
    {
     
        if ($article->status === 'published') {
            return true;
        }

      
        if ($user && $user->role === 'admin') {
            return true;
        }

        return $user && $user->id === $article->user_id;
    }

   public function create(User $user)
{
    return in_array($user->role, ['writer', 'admin']);
}
    public function update(User $user, Article $article): bool
    {
        return $user->role === 'admin'
            || $user->id === $article->user_id;
    }

   
    public function delete(User $user, Article $article): bool
    {
        return $user->role === 'admin'
            || $user->id === $article->user_id;
    }
}
