<?php

namespace App\Http\Controllers\Instructor;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LessonOrderController extends Controller
{
    public function update(Request $request, Course $course)
    {
        $user = $request->user();

        // allow owner instructor or admins
        if ($user->id !== $course->instructor_id && !$user->hasAnyRole(['Admin','Super Admin'])) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:lessons,id',
        ]);

        foreach ($data['order'] as $position => $id) {
            \App\Models\Lesson::where('id', $id)->update(['position' => $position + 1]);
        }

        return response()->json(['status' => 'ok']);
    }
}
