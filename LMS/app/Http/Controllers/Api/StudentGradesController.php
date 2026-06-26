<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class StudentGradesController extends Controller
{
    public function show(int $id): JsonResponse
    {
        return response()->json([
            'message' => 'Not implemented',
        ], 501);
    }
}
