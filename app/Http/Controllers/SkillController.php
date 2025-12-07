<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddPrerequisiteRequest;
use App\Http\Requests\StoreSkillRequest;
use App\Http\Resources\SkillResource;
use App\Models\Skill;
use App\Services\PrerequisiteService;

class SkillController extends Controller
{
    public function __construct(
        private PrerequisiteService $prerequisiteService,
    ) {

    }
    // Note: i only used index and store because the assesment does not require full CRUD.
    public function index()
    {
        $skills = Skill::with(['prerequisites', 'requiredBy'])
            ->orderBy('name')
            ->paginate( 25);

        return SkillResource::collection($skills);
    }

    public function store(StoreSkillRequest $request)
    {
        $skill = Skill::create($request->validated());
        return response()->json([
            'message' => 'Skill created successfully',
            'data' => new SkillResource($skill),
        ], 201);
    }

    public function addPrerequisite(AddPrerequisiteRequest $request, Skill $skill)
    {
        $result = $this->prerequisiteService->addPrerequisite(
            $skill->id,
            $request->validated()['prerequisite_id']
        );

        if (!$result['success']) {
            return response()->json($result, 422);
        }

        return response()->json([
            'message' => 'Prerequisite added successfully',
            'data' => new SkillResource($result['skill']),
        ], 201);
    }

}
