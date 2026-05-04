<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('student')->get();
        return view('attendances.index', compact('attendances'));
    }

    public function create()
    {
        $students = Student::all();
        return view('attendances.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'attendance_id' => 'nullable|string',
            'student_id' => 'required',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,leave',
            'check_in_time' => 'nullable|string|date_format:H:i',
            'check_out_time' => 'nullable|string|date_format:H:i',
            'late_minutes' => 'nullable|integer|min:0',
            'early_leave_minutes' => 'nullable|integer|min:0',
            'remarks' => 'nullable|string|max:500',
        ]);

        // ensure is_holiday is set based on whether the checkbox was present in the request
        $validatedData['is_holiday'] = $request->has('is_holiday');

        // Log submitted remarks for debugging
        Log::info('Attendance.store: submitted remarks', ['remarks' => $validatedData['remarks'] ?? null]);

        $attendance = new Attendance();
        $attendance->fill($validatedData)->save();

        // Log saved remarks
        Log::info('Attendance.store: saved remarks', ['id' => $attendance->id ?? null, 'remarks' => $attendance->remarks ?? null]);

        return redirect()->route('attendances.index')->with('success', 'Attendance recorded successfully.');
    }

    public function edit(Attendance $attendance)
    {
        $students = Student::all();
        return view('attendances.edit', compact('attendance', 'students'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validatedData = $request->validate([
            'attendance_id' => 'nullable|string',
            'student_id' => 'required',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,leave',
            'check_in_time' => 'nullable|string|date_format:H:i',
            'check_out_time' => 'nullable|string|date_format:H:i',
            'late_minutes' => 'nullable|integer|min:0',
            'early_leave_minutes' => 'nullable|integer|min:0',
            'remarks' => 'nullable|string|max:500',
        ]);

        // ensure is_holiday is set based on whether the checkbox was present in the request
        $validatedData['is_holiday'] = $request->has('is_holiday');

        // If remarks is not provided (user left textarea empty), do not overwrite existing remarks.
        // HTML sends an empty string when textarea is left blank; detect that and remove from update data.
        if ($request->has('remarks') && trim($request->input('remarks')) === '') {
            unset($validatedData['remarks']);
        }

        // Log submitted remarks for debugging
        Log::info('Attendance.update: submitted remarks', ['id' => $attendance->id ?? null, 'remarks' => $validatedData['remarks'] ?? null]);

        $attendance->fill($validatedData)->save();

        // Log saved remarks
        Log::info('Attendance.update: saved remarks', ['id' => $attendance->id ?? null, 'remarks' => $attendance->remarks ?? null]);

        return redirect()->route('attendances.index')->with('success', 'Attendance updated successfully.');
    }

    public function show(Attendance $attendance)
    {
        return view('attendances.show', compact('attendance'));
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()->route('attendances.index');
    }
}
