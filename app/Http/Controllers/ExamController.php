<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Course;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with('course')->get();
        return view('exams.index', compact('exams'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('exams.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $exam = new Exam();
        $exam->name = $request->name;
        $exam->course_id = $request->course_id;
        $exam->exam_type = $request->exam_type;
        $exam->date = $request->date;
        $exam->time = $request->time;
        $exam->location = $request->location;
        $exam->total_marks = $request->total_marks;
        $exam->passing_marks = $request->passing_marks;
        $exam->duration = $request->duration;
        $exam->status = $request->status;
        $exam->save();

        return redirect()->route('exams.index');
    }

    public function edit(Exam $exam)
    {
        $courses = Course::all();
        return view('exams.edit', compact('exam', 'courses'));
    }

    public function update(Request $request, Exam $exam)
    {
        $exam->name = $request->name;
        $exam->course_id = $request->course_id;
        $exam->exam_type = $request->exam_type;
        $exam->date = $request->date;
        $exam->time = $request->time;
        $exam->location = $request->location;
        $exam->total_marks = $request->total_marks;
        $exam->passing_marks = $request->passing_marks;
        $exam->duration = $request->duration;
        $exam->status = $request->status;
        $exam->save();

        return redirect()->route('exams.index');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();

        return redirect()->route('exams.index');
    }
}
