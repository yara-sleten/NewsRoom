<?php

namespace App\Http\Resources\V2;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
            'title' => $this->title,

            'content' => $this->content,

            'author' => $this->user->name,

            'published_at' => $this->published_at,

            'reading_time' => ceil(str_word_count($this->content) / 200),

            'tags' => $this->tags->pluck('name'),

            'comments_count' => $this->comments()->count(),
        ];
    }
}
