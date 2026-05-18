<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\LiveClass;
use App\Services\LiveClassService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class LiveClassRoomController extends Controller
{
    public function __construct(protected LiveClassService $liveClasses)
    {
    }

    public function show(Request $request, LiveClass $liveClass): JsonResponse
    {
        try {
            $payload = $this->liveClasses->joinPayload($liveClass, $request->user());

            return response()->json([
                'success' => true,
                'message' => 'Room access granted.',
                'data' => [
                    'live_class' => $liveClass->load(['course', 'instructor']),
                    'join_payload' => $payload,
                ],
            ]);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    public function end(Request $request, LiveClass $liveClass): JsonResponse
    {
        try {
            $completed = $this->liveClasses->complete($liveClass, $request->user());

            return response()->json([
                'success' => true,
                'message' => 'Live class ended successfully.',
                'data' => [
                    'id' => $completed->id,
                    'status' => $completed->status,
                ],
            ]);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'Unable to end the live class right now.',
            ], 500);
        }
    }

    public function recording(Request $request, LiveClass $liveClass): JsonResponse
    {
        try {
            $payload = $this->liveClasses->recordingPayload($liveClass, $request->user());

            return response()->json([
                'success' => true,
                'message' => 'Recording access granted.',
                'data' => [
                    'live_class' => $payload['live_class'],
                    'recording_url' => $payload['recording_url'],
                ],
            ]);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }
}
