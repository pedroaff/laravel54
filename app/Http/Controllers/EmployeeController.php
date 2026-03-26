<?php

namespace App\Http\Controllers;

use App\Data\MockData;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = MockData::getEmployees();

        return response()->json([
            'success' => true,
            'data' => $employees,
            'count' => count($employees),
        ]);
    }

    public function show($id)
    {
        $employee = MockData::getEmployeeById($id);

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Employee not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $employee,
        ]);
    }
}
