<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\SkillApiController;

Route::prefix('v1')->group(function () {
    Route::get('/skills', [SkillApiController::class, 'index']);
});
