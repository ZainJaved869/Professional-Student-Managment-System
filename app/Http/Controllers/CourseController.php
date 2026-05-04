<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $course = new Course();
        $course->code = $request->code;
        $course->name = $request->name;
        $course->description = $request->description;
        $course->instructor_name = $request->instructor_name;
        $course->department = $request->department;
        $course->credit_hours = $request->credit_hours;
        $course->semester = $request->semester;
        $course->max_students = $request->max_students;
        $course->status = $request->status ?? 'active';
        $course->prerequisites = $request->prerequisites;
        $course->save();

        return redirect()->route('courses.index');
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $course->code = $request->code;
        $course->name = $request->name;
        $course->description = $request->description;
        $course->instructor_name = $request->instructor_name;
        $course->department = $request->department;
        $course->credit_hours = $request->credit_hours;
        $course->semester = $request->semester;
        $course->max_students = $request->max_students;
        $course->status = $request->status ?? 'active';
        $course->prerequisites = $request->prerequisites;
        $course->save();

        return redirect()->route('courses.index');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('courses.index');
    }
}
