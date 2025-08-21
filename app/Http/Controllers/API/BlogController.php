<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\BlogService;
use App\Traits\ApiResponse;
use App\Http\Requests\CreateBlogRequest;
use App\Http\Resources\BlogResource;
use App\Http\Requests\UpdateBlogRequest;
use App\Models\Blog;

class BlogController extends Controller
{

    public function __construct(protected BlogService $blogService) {}

       public function store(CreateBlogRequest $request)
    {
        $attributes = $request->validated();

        try {
            $data = $this->blogService->createBlog($attributes);

            return (new ApiResponse('', 'Blog Created Successfully'))->successResponse();

        } catch (\Throwable $th) {
            return (new ApiResponse(
                '',
                ''
            ))->errorResponse();
        }
    }

        public function index()
    {
        $perPage = request('per_page',10);
        try {
            $blogs = $this->blogService->getAllBlogs($perPage);
            $data = BlogResource::collection($blogs);
            $pagination = [
            'current_page' => $blogs->currentPage(),
            'total_pages' => $blogs->lastPage(),
            'per_page' => $blogs->perPage(),
            'total_records' => $blogs->total(),
            ];

            return (new ApiResponse($data, 'Blogs Fetched Successfully',$pagination))->successResponse();

        } catch (\Throwable $th) {
            return (new ApiResponse(
                '',
                ''
            ))->errorResponse();
        }
    }

         public function show($blogId)
    {
        try {
            $blog = $this->blogService->getBlogById($blogId);
            $data = new BlogResource($blog);
            return (new ApiResponse($data, 'Blog Fetched Successfully',))->successResponse();
        } catch (\Throwable $th) {
            return (new ApiResponse(
                '',
                ''
            ))->errorResponse();
        }
    }


    

      public function update(UpdateBlogRequest $request, Blog $blog)
    {
        $attributes = $request->validated();

        try {
            $updatedBlog = $this->blogService->updateBlog($blog, $attributes);
            $data = new BlogResource($updatedBlog);
            return (new ApiResponse($data, 'Blog Updated Successfully'))->successResponse();
        } catch (\Throwable $th) {
            return (new ApiResponse('', ''))->errorResponse();
        }
    }

    
      public function destroy(Blog $blog)
    {
        try {
            $this->blogService->deleteBlog($blog);
            return (new ApiResponse('', 'Blog Deleted Successfully'))->successResponse();
        } catch (\Throwable $th) {
            return (new ApiResponse('', ''))->errorResponse();
        }
    }
}
