<?php

use App\Http\Controllers\SkillController;
use App\Http\Controllers\TraineeSkillController;
use Illuminate\Support\Facades\Route;


Route::prefix('skills')->group(function () {
    Route::get('/', [SkillController::class, 'index']);
    Route::post('/', [SkillController::class, 'store']);
    Route::post('/{skill}/prerequisites', [SkillController::class, 'addPrerequisite']);
});


Route::prefix('trainees/{traineeId}')->group(function () {
    Route::get('/recommendations', [TraineeSkillController::class, 'recommendations']);
    Route::get('/skills', [TraineeSkillController::class, 'completedSkills']);
    Route::post('/skills', [TraineeSkillController::class, 'completeSkill']);
});
