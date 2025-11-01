<?php

namespace App\Http\Responses;

class ApiResponse
{
    public static function success(int $statusCode, string $message = null, ?array $data = null)
    {
        $response = [
            'success' => true,
        ];
        if ($message) {
            $response['message'] = $message;
        }
        if ($data) {
            $response['data'] = $data;
        }
        return response()->json($response, $statusCode);
    }

    public static function error(int $statusCode, string $message = null, ?array $errors = null)
    {
        $response = [
            'success' => false,
        ];
        if ($message) {
            $response['message'] = $message;
        }
        if ($errors) {
            $response['errors'] = $errors;
        }
        return response()->json($response, $statusCode);
    }
}