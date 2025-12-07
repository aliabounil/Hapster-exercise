<?php
namespace App\Services;

use App\Models\CompletedSkill;
use App\Models\Skill;

class TraineeProgressService
{
    public function completedSkills(int $traineeId)
    {
        return CompletedSkill::where('trainee_id', $traineeId)
            ->with('skill')
            ->orderBy('completed_at', 'desc')
            ->get();
    }
    public function completeSkillForTrainee(int $traineeId , $skillId)
    {
          $skill = Skill::findOrFail($skillId);
        $completed = CompletedSkill::firstOrCreate(
            [
                'trainee_id' => $traineeId,
                'skill_id' => $skillId,
            ],
            [
                'completed_at' => now(),
            ],
        );
        $alreadyCompleted = !$completed->wasRecentlyCreated;
           $completed->setRelation('skill', $skill);
        return [
            'completed' => $completed,
            'already_completed' => $alreadyCompleted,
        ];
      }

}
