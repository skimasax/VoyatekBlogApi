<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Enums\ImagePhotoType;

class PostResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'blog_id' => $this->blog_id,
            'title' => $this->title,
            'content' => $this->content,
            'image' => $this->image ? showFileUrl(ImagePhotoType::BLOG_IMAGE->value, $this->image) : null,
            'likes' => $this->likes_count ?? $this->likes->count(),
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}
