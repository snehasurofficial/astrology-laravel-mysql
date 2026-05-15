<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLiveClassRequest;
use App\Http\Requests\UpdateLiveClassRequest;
use App\Models\LiveClass;
use App\Services\LiveClassService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class LiveClassController extends Controller
{
    public function __construct(protected LiveClassService $liveClasses)
    {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->liveClasses->paginateForUser($request->user(), (int) $request->integer('per_page', 15)),
        ]);
    }

    public function store(StoreLiveClassRequest $request): JsonResponse
    {
        $liveClass = $this->liveClasses->create($request->validated(), $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Live class created successfully.',
            'data' => $liveClass->load(['course', 'instructor']),
        ], 201);
    }

    public function update(UpdateLiveClassRequest $request, LiveClass $liveClass): JsonResponse
    {
        try {
            $liveClass = $this->liveClasses->update($liveClass, $request->validated(), $request->user());

            return response()->json([
                'success' => true,
                'message' => 'Live class updated successfully.',
                'data' => $liveClass,
            ]);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    public function destroy(Request $request, LiveClass $liveClass): JsonResponse
    {
        try {
            $this->liveClasses->delete($liveClass, $request->user());

            return response()->json([
                'success' => true,
                'message' => 'Live class deleted successfully.',
            ]);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    public function start(Request $request, LiveClass $liveClass): JsonResponse
    {
        try {
            $liveClass = $this->liveClasses->start($liveClass, $request->user());

            return response()->json([
                'success' => true,
                'message' => 'Live class started successfully.',
                'data' => $liveClass,
            ]);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    public function show(Request $request, LiveClass $liveClass): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $liveClass->load(['course', 'instructor']),
        ]);
    }

    public function syncRecording(Request $request, LiveClass $liveClass): JsonResponse
    {
        try {
            $liveClass = $this->liveClasses->syncRecordingLink($liveClass, $request->user());

            return response()->json([
                'success' => true,
                'message' => 'Recording URL synced successfully.',
                'data' => $liveClass,
            ]);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    public function myLiveClasses(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->liveClasses->upcomingForStudent($request->user()),
            'recorded' => $this->liveClasses->recordedForStudent($request->user()),
        ]);
    }

    public function enroll(Request $request, LiveClass $liveClass): JsonResponse
    {
        try {
            $this->liveClasses->enroll($request->user(), $liveClass);

            return response()->json([
                'success' => true,
                'message' => 'Enrolled in standalone live class successfully.',
            ]);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    public function join(Request $request, LiveClass $liveClass): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Join credentials generated successfully.',
                'data' => $this->liveClasses->joinPayload($liveClass, $request->user()),
            ]);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    public function recording(Request $request, LiveClass $liveClass): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Recording access granted.',
                'data' => $this->liveClasses->recordingPayload($liveClass, $request->user()),
            ]);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }
}
