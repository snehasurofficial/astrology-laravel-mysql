<?php

namespace App\Http\Requests;

use App\Models\LiveClass;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLiveClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'start_time' => ['sometimes', 'required', 'date'],
            'end_time' => ['sometimes', 'required', 'date', 'after:start_time'],
            'is_recorded' => ['nullable', 'boolean'],
            'recording_url' => ['nullable', 'url', 'max:2048'],
            'status' => ['sometimes', Rule::in(LiveClass::STATUSES)],
        ];
    }
}
