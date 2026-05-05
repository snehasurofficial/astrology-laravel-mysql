<?php

namespace App\Http\Controllers;

use App\Models\LiveClass;
use App\Services\LiveClassService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use InvalidArgumentException;

class LiveClassRoomController extends Controller
{
    public function show(LiveClass $liveClass, LiveClassService $liveClasses): View|RedirectResponse
    {
        try {
            $payload = $liveClasses->joinPayload($liveClass, auth()->user());
        } catch (InvalidArgumentException $exception) {
            return redirect()
                ->route('live-classes.my')
                ->with('error', $exception->getMessage());
        }

        return view('live-classes.room', [
            'liveClass' => $liveClass->loadMissing(['course', 'instructor']),
            'joinPayload' => $payload,
        ]);
    }

    public function end(Request $request, LiveClass $liveClass, LiveClassService $liveClasses): JsonResponse
    {
        try {
            $completed = $liveClasses->complete($liveClass, $request->user());

            return response()->json([
                'success' => true,
                'message' => 'Live class ended successfully.',
                'redirect_url' => route('live-classes.manage'),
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

    public function recording(LiveClass $liveClass, LiveClassService $liveClasses): View|RedirectResponse
    {
        try {
            $payload = $liveClasses->recordingPayload($liveClass, auth()->user());
        } catch (InvalidArgumentException $exception) {
            return redirect()
                ->route('live-classes.my')
                ->with('error', $exception->getMessage());
        }

        return view('live-classes.recording', [
            'liveClass' => $payload['live_class'],
            'recordingUrl' => $payload['recording_url'],
        ]);
    }
}
