<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelperController extends Controller
{

    /**
     * Helper function to send responses from API
     */
    public static function jsonResponse($data, $error, $msg, $status = 200) {
        $response = [
            "data" => $data,
            "error" => $error,
            "msg" => $msg,
        ];

        return response()->json($response, $status);
    }
}
