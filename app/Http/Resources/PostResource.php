<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'id'=>$this->id,
            'title'=>$this->title,
            'content'=>$this->content,
            'cover_url'=>$this->cover_url,
            'category'=> new CategoryResource($this->whenLoaded('category')),
            'author'=> new UserResource($this->whenLoaded('author')),
            'bookmarked_count' => $this->bookmarkedBy()->count(),
            'created_at'=>$this->created_at,
          ];
    }
}
