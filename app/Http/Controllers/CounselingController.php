<?php

namespace App\Http\Controllers;

use App\Models\Counseling;
use Illuminate\Http\Request;

class CounselingController extends Controller
{
    public function index()
    {
        return response()->json(Counseling::with('student.schoolClass')->latest('date')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'topic' => 'required|string',
            'problem' => 'nullable|string',
            'solution' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        $counseling = Counseling::create($validated);
        return response()->json($counseling->load('student.schoolClass'), 201);
    }

    public function show(Counseling $counseling)
    {
        return response()->json($counseling->load('student.schoolClass'));
    }

    public function update(Request $request, Counseling $counseling)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'topic' => 'required|string',
            'problem' => 'nullable|string',
            'solution' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        $counseling->update($validated);
        return response()->json($counseling->load('student.schoolClass'));
    }

    public function destroy(Counseling $counseling)
    {
        $counseling->delete();
        return response()->json(null, 204);
    }
}
