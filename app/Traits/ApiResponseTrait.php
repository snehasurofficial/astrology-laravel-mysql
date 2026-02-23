<?php

namespace App\Traits;

trait ApiResponseTrait
{
    /**
     * Standard API success response
     */
    protected function success($message = '', $data = [], $errors = [])
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data,
            'errors' => $errors,
        ]);
    }

    /**
     * Standard API error response
     */
    protected function error($message = '', $data = [], $errors = [])
    {
        return response()->json([
            'status' => false,
            'message' => $message,
            'data' => $data,
            'errors' => $errors,
        ]);
    }
}
