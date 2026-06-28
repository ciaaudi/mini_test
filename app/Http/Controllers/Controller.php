<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

abstract class Controller
{
    protected function ajaxSuccess(string $message, ?string $redirect = null, array $data = []): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'redirect' => $redirect,
            'data' => $data,
        ]);
    }

    protected function ajaxError(string $message, int $status = 422, array $errors = []): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }
}
