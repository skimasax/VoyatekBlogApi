<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PostService;
use App\Services\InteractionService;
use App\Enums\ImagePhotoType;
use App\Http\Requests\CreatePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Blog;
use Illuminate\Support\Facades\Log;
use App\Traits\ApiResponse;
use App\Http\Resources\PostResource;
use App\Models\Post;

class PostController extends Controller
{
    public function __construct(
        protected PostService $postService,
        protected InteractionService $interactionService
    ){}

      public function index()
    {
        try {
            $blogId = request('blog_id');
            $perPage = request('per_page',10);
            $posts = $this->postService->getPosts($blogId,$perPage);
            $pagination = [
            'current_page' => $posts->currentPage(),
            'total_pages' => $posts->lastPage(),
            'per_page' => $posts->perPage(),
            'total_records' => $posts->total(),
            ];

            $data= PostResource::collection($posts);

            return (new ApiResponse($data, 'Posts Fetched Successfully', $pagination))->successResponse();
        } catch (\Throwable $th) {
            Log::error("Fetch Posts Error: ".$th->getMessage(), ['blog_id' => $blog->id]);
            return (new ApiResponse('', 'Failed to fetch posts'))->errorResponse();
        }
    }

    public function store(CreatePostRequest $request)
    {
        $attributes = $request->validated();
        if ($request->hasFile('image')) {
            $attributes['image'] = $request->File('image')?uploadFile($request->File('image'), ['jpg','jpeg','png','gif'], ImagePhotoType::BLOG_IMAGE->value,'3145728') : null ;
        }

        try {
            $post = $this->postService->createPost($attributes);
            return (new ApiResponse('', 'Post Created Successfully'))->successResponse();
        } catch (\Throwable $th) {
            Log::error("Create Post Error: ".$th->getMessage());
            return (new ApiResponse('', 'Failed to create post'))->errorResponse();
        }
    }

     public function show($postId)
    {
        try {
            $post = $this->postService->getPostById($postId);
            $data=new PostResource($post);
            return (new ApiResponse($data,'Post Fetched Successfully'))->successResponse();
        } catch (\Throwable $th) {
            Log::error("Show Post Error: ".$th->getMessage(), ['post_id' => $post->id]);
            return (new ApiResponse('', 'Failed to fetch post'))->errorResponse();
        }
    }

    public function update(UpdatePostRequest $request, $postId)
    {
        $attributes = $request->validated();
         if ($request->hasFile('image')) {
            $attributes['image'] = $request->File('image')?uploadFile($request->File('image'), ['jpg','jpeg','png','gif'], ImagePhotoType::BLOG_IMAGE->value,'3145728') : null ;
        }


        try {
            $updatedPost = $this->postService->updatePost($postId, $attributes);
            $data=new PostResource($updatedPost);
            return (new ApiResponse($data, 'Post Updated Successfully'))->successResponse();
        } catch (\Throwable $th) {
            Log::error("Update Post Error: ".$th->getMessage());
            return (new ApiResponse('', $th->getMessage()))->errorResponse();
        }
    }

    public function destroy(Post $post)
    {
        try {
            $this->postService->deletePost($post);
            return (new ApiResponse('', 'Post Deleted Successfully'))->successResponse();
        } catch (\Throwable $th) {
            Log::error("Delete Post Error: ".$th->getMessage(), ['post_id' => $post->id]);
            return (new ApiResponse('', 'Failed to delete post'))->errorResponse();
        }
    }


     public function like(Post $post, Request $request)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);

        try {
            $like = $this->interactionService->likePost($post, $request->user_id);
            return (new ApiResponse('', 'Post Liked Successfully'))->successResponse();
        } catch (\Throwable $th) {
            Log::error("Like Post Error: ".$th->getMessage(), ['post_id' => $post->id]);
            return (new ApiResponse('', 'Failed to like post'))->errorResponse();
        }
    }

    public function comment(Post $post, Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'comment' => 'required|string',
        ]);

        try {
            $comment = $this->interactionService->commentPost(
                $post,
                $request->user_id,
                $request->comment
            );
            return (new ApiResponse('', 'Comment Added Successfully'))->successResponse();
        } catch (\Throwable $th) {
            Log::error("Comment Post Error: ".$th->getMessage(), ['post_id' => $post->id]);
            return (new ApiResponse('', 'Failed to add comment'))->errorResponse();
        }
    }
}
