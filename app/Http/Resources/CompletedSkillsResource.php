<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompletedSkillsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->skill?->id,
            'name' => $this->skill?->name,
            'description' => $this->skill?->description,
             'completed_at' => $this->completed_at?->toISOString(),
        ];
    }
}

