<?php

namespace App\Http\Requests;

use App\Models\LiveClass;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLiveClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'instructor_id' => ['nullable', 'exists:users,id'],
            'start_time' => ['required', 'date', 'after_or_equal:now'],
            'end_time' => ['required', 'date', 'after:start_time'],
            'is_recorded' => ['nullable', 'boolean'],
            'recording_url' => ['nullable', 'url', 'max:2048'],
            'status' => ['sometimes', Rule::in(LiveClass::STATUSES)],
        ];
    }
}
