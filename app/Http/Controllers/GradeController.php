<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        $grades = Grade::with('student', 'course')->get();
        return view('grades.index', compact('grades'));
    }

    public function create()
    {
        $students = Student::all();
        $courses = Course::all();
        return view('grades.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $grade = new Grade();
        $grade->student_id = $request->student_id;
        $grade->course_id = $request->course_id;
        $grade->subject = $request->subject;
        $grade->marks = $request->marks;
        $grade->total_marks = $request->total_marks;
        $grade->percentage = $request->percentage;
        $grade->grade = $request->grade;
        $grade->date = $request->date;
        $grade->semester = $request->semester;
        $grade->remarks = $request->remarks;
        $grade->save();

        return redirect()->route('grades.index');
    }

    public function edit(Grade $grade)
    {
        $students = Student::all();
        $courses = Course::all();
        return view('grades.edit', compact('grade', 'students', 'courses'));
    }

    public function update(Request $request, Grade $grade)
    {
        $grade->student_id = $request->student_id;
        $grade->course_id = $request->course_id;
        $grade->subject = $request->subject;
        $grade->marks = $request->marks;
        $grade->total_marks = $request->total_marks;
        $grade->percentage = $request->percentage;
        $grade->grade = $request->grade;
        $grade->date = $request->date;
        $grade->semester = $request->semester;
        $grade->remarks = $request->remarks;
        $grade->save();

        return redirect()->route('grades.index');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();

        return redirect()->route('grades.index');
    }
}
