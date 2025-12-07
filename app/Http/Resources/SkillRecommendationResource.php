<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SkillRecommendationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
        'trainee_id' => $this['trainee_id'],
            'completed_skills_count' => count($this['completed_skill_ids']),
        'eligible_skills_count' => $this['skills']->count(),
        'recommendations' => $this['skills']->map(fn ($skill) => [
        'id' => $skill->id,
            'name' => $skill->name,
             'description' => $skill->description,
            'prerequisites' => $skill->prerequisites->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name,

                ])

        ])
        ];
    }
}
