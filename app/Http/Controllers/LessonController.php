<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    /**
     * Reorder lessons
     */
    public function reorder(Request $request, Course $course)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'required|integer|exists:lessons,id'
        ]);

        $order = $request->input('order');

        // Update each lesson's position
        foreach ($order as $position => $lessonId) {
            $lesson = $course->lessons()->find($lessonId);
            if ($lesson) {
                $lesson->update(['position' => $position + 1]); // Position starts from 1
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Lessons reordered successfully'
        ]);
    }
}
