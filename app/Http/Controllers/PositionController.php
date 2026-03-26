<?php

namespace App\Http\Controllers;

use App\Data\MockData;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index()
    {
        $positions = MockData::getPositions();

        return response()->json([
            'success' => true,
            'data' => $positions,
            'count' => count($positions),
        ]);
    }

    public function show($id)
    {
        $position = MockData::getPositionById($id);

        if (!$position) {
            return response()->json([
                'success' => false,
                'message' => 'Position not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $position,
        ]);
    }
}
