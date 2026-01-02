<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class LessonOrderController extends Controller
{
    public function update(Request $request, Course $course)
    {
        $order = $request->input('order', []);

        foreach ($order as $index => $item) {
            $lessonId = $item['value'] ?? null;
            if (! $lessonId) {
                continue;
            }

            $lesson = $course->lessons()->find($lessonId);
            if ($lesson) {
                $lesson->position = $index + 1;
                $lesson->save();
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
