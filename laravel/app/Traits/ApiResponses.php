<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

/**
 * Reusable helpers that return JSON responses in one consistent format.
 * Any controller (or the exception handler) can pull them in with "use ApiResponses;".
 */
trait ApiResponses
{
    /**
     * Shortcut for a 200 OK response.
     * Most successful requests only need a message and, optionally, some data.
     */
    protected function ok(string $message, mixed $data = null): JsonResponse
    {
        return $this->success($message, $data, 200);
    }

    /**
     * Generic success response.
     * The status code is sent in the body and as the real HTTP status of the response.
     */
    protected function success(string $message, mixed $data = null, int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'data'    => $data,
            'message' => $message,
            'status'  => $statusCode,
        ], $statusCode);
    }

    /**
     * Return one or more errors in the API error format.
     */
    protected function error(string|array $errors = [], ?int $statusCode = null): JsonResponse
    {
        if (is_string($errors)) {
            $errors = [['message' => $errors]];
        } elseif (isset($errors['message'])) {
            $errors = [$errors];
        }

        $statusCode ??= (int) ($errors[0]['status'] ?? 500);

        foreach ($errors as &$error) {
            $error['status'] ??= $statusCode;
        }

        return response()->json(['errors' => $errors], $statusCode);
    }

    /**
     * 403 Forbidden: the user is logged in but is not allowed to do this.
     */
    protected function notAuthorized(string $message): JsonResponse
    {
        return $this->error($message, 403);
    }
}
