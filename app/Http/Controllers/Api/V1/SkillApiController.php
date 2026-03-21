<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillApiController extends Controller
{
    public function index(Request $request)
    {
        $skills = Skill::where('status', 1)
            ->ordered()
              ->get();

        return response()->json($skills);
    }
}
