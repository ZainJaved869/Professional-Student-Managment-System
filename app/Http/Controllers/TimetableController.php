<?php

namespace App\Http\Controllers;

use App\Models\Timetable;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function index()
    {
        $timetables = Timetable::with(['course', 'teacher'])->get();
        return view('timetables.index', compact('timetables'));
    }

    public function show(Timetable $timetable)
    {
        return view('timetables.show', compact('timetable'));
    }

    public function create()
    {
        $courses = Course::all();
        $teachers = Teacher::all();
        return view('timetables.create', compact('courses', 'teachers'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'course_id' => 'required',
            'teacher_id' => 'required',
            'day' => 'required|string',
            'time' => 'required',
            'room' => 'nullable|string',
            'semester' => 'nullable|string',
            'section' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        Timetable::create($validatedData);

        return redirect()->route('timetables.index')->with('success', 'Timetable created successfully.');
    }

    public function edit(Timetable $timetable)
    {
        $courses = Course::all();
        $teachers = Teacher::all();
        return view('timetables.edit', compact('timetable', 'courses', 'teachers'));
    }

    public function update(Request $request, Timetable $timetable)
    {
        $validatedData = $request->validate([
            'course_id' => 'required',
            'teacher_id' => 'required',
            'day' => 'required|string',
            'time' => 'required',
            'room' => 'nullable|string',
            'semester' => 'nullable|string',
            'section' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        $timetable->update($validatedData);

        return redirect()->route('timetables.index')->with('success', 'Timetable updated successfully.');
    }

    public function destroy(Timetable $timetable)
    {
        $timetable->delete();

        return redirect()->route('timetables.index');
    }
}
