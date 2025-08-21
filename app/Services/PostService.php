<?php

namespace App\Services;

use App\Models\Post;

class PostService
{
    public function getPosts($blogId = null,$perPage)
{
    $query = Post::with(['likes', 'comments']);

    if ($blogId) {
        $query->where('blog_id', $blogId);
    }

    $posts = $query->paginate($perPage);

    return $posts;
}


    public function getPostById($id)
    {
        return Post::with(['likes', 'comments','comments.user'])->findOrFail($id);
    }

    public function createPost(array $data)
    {
        return Post::create($data);
    }

    public function updatePost($postId, array $data)
    {
        $post = Post::findOrFail($postId);
        $post->update($data);
        return $post;
    }

    public function deletePost(Post $post)
    {
        $post->delete();
        return true;
    }
}
