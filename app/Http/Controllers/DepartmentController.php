<?php

namespace App\Http\Controllers;

use App\Data\MockData;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = MockData::getDepartments();

        return response()->json([
            'success' => true,
            'data' => $departments,
            'count' => count($departments),
        ]);
    }

    public function show($id)
    {
        $department = MockData::getDepartmentById($id);

        if (!$department) {
            return response()->json([
                'success' => false,
                'message' => 'Department not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $department,
        ]);
    }
}
