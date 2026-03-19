<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class RescheduleBookingRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'booking_id' => 'required|exists:bookings,id',
            'date' => 'required|date',
            'slot_id' => 'required|string',
            'whatsapp_wid' => 'nullable|string',
        ];
    }
}
