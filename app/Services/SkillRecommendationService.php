<?php

namespace App\Services;

use App\Models\CompletedSkill;
use App\Models\Skill;
use App\Models\SkillPrerequisite;

class SkillRecommendationService
{
    public function getRecommendation(int $traineeId)
    {
        $completedSkillIds = CompletedSkill::where('trainee_id' , $traineeId)
        ->pluck('skill_id')
        ->toArray();
        if(empty($completedSkillIds))
        {
            return [
                'trainee_id' => $traineeId,
                 'completed_skill_ids' => $completedSkillIds,
                'skills' => collect(),
            ];
        }
        $allSkills = Skill::with('prerequisites')->get();

        $eligibleSkills = $allSkills->filter(function ($skill) use ($completedSkillIds) {
            return $this->isSkillEligible($skill, $completedSkillIds);
        });

        return [
            'trainee_id' => $traineeId,
              'completed_skill_ids' => $completedSkillIds,
            'skills' => $eligibleSkills->values(),
        ];
    }

    private function isSkillEligible(Skill $skill, array $completedSkillIds)
    {
         if (in_array($skill->id, $completedSkillIds)) {
             return false;
         }
             $prerequisiteIds = $skill->prerequisites->pluck('id')->toArray();

         if (empty($prerequisiteIds)) {
             return true;
         }
         return empty(array_diff($prerequisiteIds, $completedSkillIds));
    }

}

