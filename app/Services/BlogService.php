<?php

namespace App\Services;

use App\Models\Blog;


class BlogService
{
    public function getAllBlogs($perPage)
    {
        return Blog::with('posts')->paginate($perPage);
    }

    public function getBlogById($id)
    {
        return Blog::with('posts')->findOrFail($id);
    }

   public function createBlog(array $data)
    {
        return Blog::create($data);
    }

    public function updateBlog(Blog $blog, array $data)
    {
        $blog->update($data);
        return $blog;
    }

    public function deleteBlog(Blog $blog)
    {
        $blog->delete();
        return true;
    }
}
