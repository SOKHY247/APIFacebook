<?php

namespace App\Http\Resources\Post;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class Postresource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id'=>$this->id,
            'image_url' => $this->image_url,
            'description' => $this->description,
            'user'=>$this->getUser,
            'comments' => $this->getAllComment,
            'comment_count' => $this->getAllComment->count(),
            'likes' => $this->getAllLike,
            'Like_count' => $this->getAllLike->count(),
            

            
        ];
    }
}
