<?php
namespace App\Helpers;

use Symfony\Component\HttpFoundation\JsonResponse;

class PaymentResponseHelper
{

    public static function success(int $code = 200): JsonResponse
    {
        return response()->json(['success' => true], $code);
    }

    public static function failed(string $message = 'Invalid Request', int $code = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $code);
    }
}
