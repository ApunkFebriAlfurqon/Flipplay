<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => 'media',
            'attributes' => [
                'title' => $this->title,
                'description' => $this->description,
                'year' => $this->year,
                'genre' => $this->genre,
                'episodes' => $this->episodes,
                'created_at' => $this->created_at,
                'updated_at' => $this->updated_at,
            ],
            'relationships' => [
                'users' => UserResource::collection($this->whenLoaded('users')),
            ],
        ];
    }
}
