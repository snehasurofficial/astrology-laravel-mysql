<?php

namespace App\Http\Middleware;

use App\Models\LiveClass;
use App\Repositories\LiveClassRepository;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckEnrollment
{
    public function __construct(protected LiveClassRepository $liveClasses)
    {
    }

    public function handle(Request $request, Closure $next, string $parameter = 'liveClass'): Response
    {
        $routeValue = $request->route($parameter);

        $liveClass = $routeValue instanceof LiveClass
            ? $routeValue
            : LiveClass::query()->findOrFail($routeValue);

        if (! $request->user() || ! $this->liveClasses->userCanJoin($request->user(), $liveClass)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not enrolled for this live class.',
                ], 403);
            }

            abort(403, 'You are not enrolled for this live class.');
        }

        return $next($request);
    }
}
