<?php
namespace App\helper;
use Illuminate\Http\JsonResponse;

class ApiResponseHelper
{
    static public function myCustomResponse($error, $message, $data, $status = 200): JsonResponse
    {
        return response()->json([
            'error' => $error,
            'message' => $message,
            'data' => $data
        ]);
    }
}
