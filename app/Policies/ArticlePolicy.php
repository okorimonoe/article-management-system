<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['user', 'moderator']);
    }

    public function view(User $user, Article $article): bool
    {
        return $user->role === 'moderator' || $article->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'user';
    }

    public function update(User $user, Article $article): bool
    {
        return $user->role === 'moderator' || $article->user_id === $user->id;
    }

    public function delete(User $user, Article $article): bool
    {
        return $user->role === 'moderator' || $article->user_id === $user->id;
    }
}
