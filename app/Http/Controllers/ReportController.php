<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $studentsPerCourse = Course::withCount('students')->get();
        return view('reports.index', compact('studentsPerCourse'));
    }
}
