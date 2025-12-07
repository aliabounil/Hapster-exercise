<?php

namespace App\Services;

use App\Models\Skill;
use App\Models\SkillPrerequisite;

class PrerequisiteService
{
    public function addPrerequisite(int $skillId , int $prerequisiteId )
    {
        if($skillId == $prerequisiteId){
            return[
                'success' => false,
                'errtor' => 'A Skill cannot be prerequisite of itself',
            ];
        }
    $skill = Skill::find($skillId);
        if (!$skill) {
            return [
                'success' => false,
                'error' => 'Skill not found',
            ];
        }
              $prerequisite = Skill::find($prerequisiteId);
        if (!$prerequisite) {
            return [
                'success' => false,
                'error' => 'Prerequisite skill not found',
            ];
        }

        // Check if prerequisite already exists
        if ($skill->prerequisites()->where('prerequisite_id', $prerequisiteId)->exists()) {
            return [
                'success' => false,
                'error' => 'This prerequisite already exists',
            ];
        }
        if ($this->isCycle($skillId, $prerequisiteId)) {
            $cyclePath = $this->findCyclePath($skillId, $prerequisiteId);

            return [
                'success' => false,
                 'error' => 'Circular dependency detected',
                    'message' => 'Adding this prerequisite would create a cycle',
                'cycle_path' => $cyclePath,

            ];
        }
        $skill->prerequisites()->attach($prerequisiteId);

        return [
              'success' => true,
              'skill' => $skill->fresh(['prerequisites', 'requiredBy']),
              'prerequisite' => $prerequisite,
        ];
    }


    public function isCycle(int $skillId, int $prerequisiteId)
    {
        if ($skillId === $prerequisiteId) {
            return true;
        }

        return $this->hasPathBetween($prerequisiteId, $skillId);
    }


    public function hasPathBetween(int $sourceId, int $targetId)
    {
        $visited = [];
         return $this->pathExists($sourceId, $targetId, $visited);

    }


    private function pathExists(int $currentId, int $targetId, array &$visited)
    {
        if ($currentId === $targetId) {
            return true;
        }

        if (in_array($currentId, $visited)) {
            return false;
            }

           $visited[] = $currentId;

           $prerequisiteIds = SkillPrerequisite::where('skill_id', $currentId)
            ->pluck('prerequisite_id');
      // Walk through the prerequisite tree deeply to see
         // if we can  reach the target skill
        foreach ($prerequisiteIds as $prerequisiteId) {
            if ($this->pathExists($prerequisiteId, $targetId, $visited)) {
                return true;
            }
        }
        return false;
    }
    public function findCyclePath(int $skillId, int $prerequisiteId): ?array
    {
        if (!$this->isCycle($skillId, $prerequisiteId)) {
            return null;
        }

           $path = [];
           $this->buildCyclePath($prerequisiteId, $skillId, [], $path);

        if (!empty($path)) {
            $path = array_reverse($path);
            $path[] = $skillId;
        }

        return $path;
    }

    private function buildCyclePath(int $currentId, int $targetId, array $visited, array &$path): bool
    {
        if ($currentId === $targetId) {
            $path[] = $currentId;
            return true;
        }

         if (in_array($currentId, $visited)) {
            return false;
          }

        $visited[] = $currentId;

        $prerequisiteIds = SkillPrerequisite::where('skill_id', $currentId)
            ->pluck('prerequisite_id');

        foreach ($prerequisiteIds as $prerequisiteId) {
            if ($this->buildCyclePath($prerequisiteId, $targetId, $visited, $path)) {
                $path[] = $currentId;
                return true;
            }
        }

        return false;
    }
}
