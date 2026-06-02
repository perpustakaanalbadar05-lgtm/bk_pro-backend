<?php

namespace App\Http\Controllers;

use App\Models\Violation;
use Illuminate\Http\Request;

class ViolationController extends Controller
{
    public function index()
    {
        return response()->json(Violation::with('student.schoolClass')->latest('date')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'case_number' => 'nullable|string',
            'date' => 'required|date',
            'reporter' => 'nullable|string',
            'category' => 'required|string',
            'description' => 'required|string',
            'points' => 'nullable|integer',
            'status' => 'nullable|string',
        ]);

        $violation = Violation::create($validated);
        return response()->json($violation->load('student.schoolClass'), 201);
    }

    public function show(Violation $violation)
    {
        return response()->json($violation->load('student.schoolClass'));
    }

    public function update(Request $request, Violation $violation)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'case_number' => 'nullable|string',
            'date' => 'required|date',
            'reporter' => 'nullable|string',
            'category' => 'required|string',
            'description' => 'required|string',
            'points' => 'nullable|integer',
            'status' => 'nullable|string',
        ]);

        $violation->update($validated);
        return response()->json($violation->load('student.schoolClass'));
    }

    public function destroy(Violation $violation)
    {
        $violation->delete();
        return response()->json(null, 204);
    }
}
