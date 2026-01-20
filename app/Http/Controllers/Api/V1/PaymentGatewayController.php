<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use Illuminate\Http\JsonResponse;

class PaymentGatewayController extends Controller
{
    /**
     * Get active payment gateways only
     */
    public function active(): JsonResponse
    {
        $gateways = PaymentGateway::where('is_active', true)
            ->orderBy('sort_order')
            ->get([
                'id',
                'gateway_name',
                'display_name',
                'description',
                'currency',
                'supported_currencies',
                'logo_url',
                'is_sandbox'
            ]);

        return response()->json([
            'status' => true,
            'data' => $gateways
        ]);
    }
}
