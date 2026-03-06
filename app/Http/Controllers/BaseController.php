<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BaseController extends Controller
{
    protected function successResponse($message = '', $data = [], $code = 200)
    {
        $response['success'] = true;

        $response['message'] = $message;

        if (!empty($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $code);
    }

    protected function errorResponse($message, $data = [], $code = 500)
    {
        $response['success'] = false;

        $response['message'] = $message;

        if (!empty($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $code);
    }
}
