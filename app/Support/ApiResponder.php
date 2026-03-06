<?php

namespace App\Support;

trait ApiResponder
{
    protected function success(mixed $data = null, string $message = 'OK', int $status = 200, array $meta = []): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'meta' => (object) $meta,
        ], $status);
    }

    protected function error(string $message = 'Request failed', int $status = 422, mixed $errors = null): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }
}
