<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SkillResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
              'description' => $this->description,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
              'prerequisites' => $this->when(
                $this->relationLoaded('prerequisites'),
                fn() => $this->prerequisites->map(fn($p) => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'description' => $p->description,
                ])
            ),
                  'required_by' => $this->when(
                $this->relationLoaded('requiredBy'),
                   fn() => $this->requiredBy->map(fn ($r) => [
                    'id' => $r->id,
                    'name' => $r->name,
                ])
            ),
        ];
    }
}
