<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;

class LanguageApiController extends Controller
{
    public function index(Request $request)
    {
        $languages = Language::where('status', 1)
            ->orderBy('name')
            ->get();

        return response()->json($languages);
    }
}
