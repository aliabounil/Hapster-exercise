<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddCompletedSkillRequest;
use App\Http\Resources\CompletedSkillsResource;
use App\Http\Resources\SkillRecommendationResource;
use App\Services\SkillRecommendationService;
use App\Services\TraineeProgressService;

class TraineeSkillController extends Controller
{
    public function __construct(
        private TraineeProgressService $traineeProgressService,
       private  SkillRecommendationService $skillRecommendationService,
    ) {
    }

    public function completeSkill(AddCompletedSkillRequest $request ,int $traineeId)
    {
        // if we have the trainee table(wich is not demanded in the PDF) it will check trainee id
        // because if this i didin't add traineeId check
        $skillId = (int) $request->skillId;

        $result = $this->traineeProgressService->completeSkillForTrainee($traineeId, $skillId);

        $statusCode = $result['already_completed'] ? 200 : 201;
        $message = $result['already_completed']
            ? 'Skill was already completed'
            : 'Skill completed successfully';
        return response()->json([
            'message' => $message,
            'data' => new CompletedSkillsResource($result['completed']),
        ], $statusCode);
    }

    public function recommendations(int $traineeId)
    {
      // if we have the trainee table(wich is not demanded in the PDF) it will check trainee id
    // because if this i didin't add traineeId check
        $recommendations = $this->skillRecommendationService
            ->getRecommendation($traineeId);

        return new SkillRecommendationResource($recommendations);
    }

    public function completedSkills(int $traineeId)
    {
        // if we have the trainee table(wich is not demanded in the PDF) it will check trainee id
        // because if this i didin't add traineeId check

        // Note: not necessary to use service for this but in case of scaling we might need it so i used service
        $completed = $this->traineeProgressService->completedSkills($traineeId);

        return response()->json([
            'trainee_id' => $traineeId,
            'completed_count' => $completed->count(),
            'skills' => CompletedSkillsResource::collection($completed),
        ]);
    }

}
