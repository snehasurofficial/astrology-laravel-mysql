<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Astrologer;
use App\Models\AstrologerAbuseReport;
use App\Models\Booking;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AstrologerAbuseReportController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated',
            ], 403);
        }

        $astrologer = $this->resolveAstrologerForUser($user->id);

        if (! $astrologer) {
            return response()->json([
                'status' => false,
                'message' => 'Only astrologers can view abuse reports.',
            ], 403);
        }

        $perPage = max(1, min((int) $request->integer('per_page', 15), 100));

        $reports = AstrologerAbuseReport::query()
            ->with(['customer:id,first_name,last_name,email,mobile_no,user_code'])
            ->where('astrologer_id', $astrologer->id)
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status')->toString());
            })
            ->orderByDesc('reported_at')
            ->paginate($perPage);

        return response()->json([
            'status' => true,
            'message' => 'Abuse reports fetched successfully.',
            'data' => $reports->items(),
            'meta' => [
                'current_page' => $reports->currentPage(),
                'last_page' => $reports->lastPage(),
                'per_page' => $reports->perPage(),
                'total' => $reports->total(),
            ],
            'filters' => [
                'status' => $request->input('status'),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated',
            ], 403);
        }

        $astrologer = $this->resolveAstrologerForUser($user->id);

        if (! $astrologer) {
            return response()->json([
                'status' => false,
                'message' => 'Only astrologers can submit abuse reports.',
            ], 403);
        }

        $validated = $request->validate([
            'appointment_id' => 'required|integer|exists:bookings,id',
            'reason' => 'required|string|max:100',
            'details' => 'required|string',
        ]);

        $booking = Booking::with(['user', 'astrologer'])->find($validated['appointment_id']);

        if (! $booking) {
            return response()->json([
                'status' => false,
                'message' => 'Appointment not found.',
            ], 404);
        }

        if ((int) $booking->astrologer_id !== (int) $astrologer->id) {
            return response()->json([
                'status' => false,
                'message' => 'You can only report abuse for your own appointments.',
            ], 403);
        }

        $existingReport = AstrologerAbuseReport::where('appointment_id', $booking->id)
            ->where('astrologer_id', $astrologer->id)
            ->first();

        if ($existingReport) {
            return response()->json([
                'status' => false,
                'message' => 'An abuse report has already been submitted for this appointment.',
                'data' => [
                    'report_id' => $existingReport->id,
                    'status' => $existingReport->status,
                    'reported_at' => $existingReport->reported_at,
                ],
            ], 422);
        }

        try {
            $report = AstrologerAbuseReport::create([
                'appointment_id' => $booking->id,
                'astrologer_id' => $astrologer->id,
                'customer_id' => $booking->user_id,
                'appointment_status' => $booking->status,
                'astrologer_name' => $astrologer->name,
                'customer_name' => $booking->name ?: $booking->user?->full_name,
                'customer_email' => $booking->email ?: $booking->user?->email,
                'customer_phone' => $booking->phone ?: $booking->user?->mobile_no,
                'customer_user_code' => $booking->user?->user_code,
                'reason' => $validated['reason'],
                'details' => $validated['details'],
                'status' => 'submitted',
                'reported_at' => now(),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Abuse report submitted successfully.',
                'data' => [
                    'id' => $report->id,
                    'appointment_id' => $report->appointment_id,
                    'astrologer_id' => $report->astrologer_id,
                    'customer_id' => $report->customer_id,
                    'reason' => $report->reason,
                    'details' => $report->details,
                    'status' => $report->status,
                    'reported_at' => $report->reported_at,
                ],
            ], 201);
        } catch (QueryException $exception) {
            $isDuplicate = (string) $exception->getCode() === '23000';

            if ($isDuplicate) {
                return response()->json([
                    'status' => false,
                    'message' => 'An abuse report has already been submitted for this appointment.',
                ], 422);
            }

            Log::error('Failed to submit astrologer abuse report', [
                'appointment_id' => $validated['appointment_id'],
                'astrologer_id' => $astrologer->id,
                'message' => $exception->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to submit abuse report right now.',
            ], 500);
        } catch (\Throwable $exception) {
            Log::error('Unexpected astrologer abuse report failure', [
                'appointment_id' => $validated['appointment_id'],
                'astrologer_id' => $astrologer->id,
                'message' => $exception->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to submit abuse report right now.',
            ], 500);
        }
    }

    private function resolveAstrologerForUser(int $userId): ?Astrologer
    {
        return Astrologer::where('user_id', $userId)->first();
    }
}
