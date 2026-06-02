<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    public function index()
    {
        return response()->json(SchoolClass::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'nullable|string|max:255',
            'major' => 'nullable|string|max:255',
            'homeroom_teacher_name' => 'nullable|string|max:255',
        ]);

        $schoolClass = SchoolClass::create($validated);
        return response()->json($schoolClass, 201);
    }

    public function show(SchoolClass $schoolClass)
    {
        return response()->json($schoolClass);
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'nullable|string|max:255',
            'major' => 'nullable|string|max:255',
            'homeroom_teacher_name' => 'nullable|string|max:255',
        ]);

        $schoolClass->update($validated);
        return response()->json($schoolClass);
    }

    public function destroy(SchoolClass $schoolClass)
    {
        $schoolClass->delete();
        return response()->json(null, 204);
    }
}
