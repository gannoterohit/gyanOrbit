<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('articles.view');
    }

    public function view(User $user, Post $post): bool
    {
        if (! $user->hasPermission('articles.view')) {
            return false;
        }

        if ($user->hasPermission('articles.review') || $user->hasPermission('articles.publish')) {
            return true;
        }

        return $post->author_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('articles.create');
    }

    public function update(User $user, Post $post): bool
    {
        if (! $user->hasPermission('articles.update')) {
            return false;
        }

        if ($user->hasPermission('articles.review') || $user->hasPermission('articles.publish')) {
            return true;
        }

        return $post->author_id === $user->id;
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->hasPermission('articles.delete');
    }

    public function restore(User $user, Post $post): bool
    {
        return $user->hasPermission('articles.delete');
    }

    public function submit(User $user, Post $post): bool
    {
        return $user->hasPermission('articles.submit')
            && ($post->author_id === $user->id || $user->hasPermission('articles.review'));
    }

    public function review(User $user, Post $post): bool
    {
        return $user->hasPermission('articles.review');
    }

    public function publish(User $user, Post $post): bool
    {
        return $user->hasPermission('articles.publish');
    }
}
