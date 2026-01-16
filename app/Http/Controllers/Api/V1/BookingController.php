<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Astrologer;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Get user's bookings
     */
    public function index(Request $request)
    {
        $bookings = Booking::where('user_id', $request->user()->id)
            ->with(['astrologer'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $bookings
        ]);
    }

    /**
     * Get available astrologers
     */
    public function astrologers()
    {
        $astrologers = Astrologer::where('is_active', true)->get();

        $astrologers = $astrologers->map(function ($astrologer) {
            $astrologerArray = $astrologer->toArray();
            $astrologerArray['image_url'] = $astrologer->getFirstMediaUrl('photo');
            // Add skills (assuming relation or attribute 'skills')
            $astrologerArray['skills'] = method_exists($astrologer, 'skills') ? $astrologer->skills : ($astrologer->skills ?? []);
            // Add availability slots (assuming relation or attribute 'availability_slots')
            $astrologerArray['availability_slots'] = method_exists($astrologer, 'availability_slots') ? $astrologer->availability_slots : ($astrologer->availability_slots ?? []);
            return $astrologerArray;
        });

        return response()->json([
            'success' => true,
            'data' => $astrologers
        ]);
    }

    /**
     * Get astrologer details
     */
    public function astrologerDetails($id)
    {
        $astrologer = Astrologer::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $astrologer
        ]);
    }

    /**
     * Create a new booking
     */
    public function store(Request $request)
    {
        $request->validate([
            'astrologer_id' => 'required|exists:astrologers,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'date' => 'required|date|after:today',
            'time' => 'required|string',
            'birth_date' => 'nullable|date',
            'birth_time' => 'nullable|string',
            'birth_place' => 'nullable|string',
            'query' => 'nullable|string',
        ]);

        $astrologer = Astrologer::findOrFail($request->astrologer_id);

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'astrologer_id' => $request->astrologer_id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'date' => $request->date,
            'time' => $request->time,
            'rate' => $astrologer->rate,
            'status' => 'pending',
            'birth_date' => $request->birth_date,
            'birth_time' => $request->birth_time,
            'birth_place' => $request->birth_place,
            'query' => $request->query,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking created successfully',
            'data' => $booking->load('astrologer')
        ], 201);
    }

    /**
     * Get booking details
     */
    public function show(Request $request, $id)
    {
        $booking = Booking::where('user_id', $request->user()->id)
            ->with(['astrologer'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $booking
        ]);
    }

    /**
     * Cancel booking
     */
    public function cancel(Request $request, $id)
    {
        $booking = Booking::where('user_id', $request->user()->id)
            ->findOrFail($id);

        if ($booking->status === 'completed' || $booking->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Booking cannot be cancelled'
            ], 422);
        }

        $booking->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Booking cancelled successfully',
            'data' => $booking
        ]);
    }
}
