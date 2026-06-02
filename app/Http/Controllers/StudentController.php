<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return response()->json(Student::with('schoolClass')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'school_class_id' => 'nullable|exists:school_classes,id',
            'nis' => 'nullable|string|max:255',
            'nisn' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'gender' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:255',
            'parent_job' => 'nullable|string|max:255',
            'entrance_year' => 'nullable|string|max:255',
        ]);

        $student = Student::create($validated);
        return response()->json($student->load('schoolClass'), 201);
    }

    public function show(Student $student)
    {
        return response()->json($student->load('schoolClass'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'school_class_id' => 'nullable|exists:school_classes,id',
            'nis' => 'nullable|string|max:255',
            'nisn' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'gender' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:255',
            'parent_job' => 'nullable|string|max:255',
            'entrance_year' => 'nullable|string|max:255',
        ]);

        $student->update($validated);
        return response()->json($student->load('schoolClass'));
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return response()->json(null, 204);
    }
}
