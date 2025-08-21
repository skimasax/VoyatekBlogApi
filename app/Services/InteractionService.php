<?php

namespace App\Services;

use App\Models\Post;

class InteractionService
{
    public function likePost(Post $post, $userId)
    {
        return $post->likes()->firstOrCreate(['user_id' => $userId]);
    }

    public function commentPost(Post $post, $userId, $comment)
    {
        return $post->comments()->create([
            'user_id' => $userId,
            'comment' => $comment
        ]);
    }
}
