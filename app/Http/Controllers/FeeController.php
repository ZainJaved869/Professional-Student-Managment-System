<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use App\Models\Student;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    public function index()
    {
        $fees = Fee::with('student')->get();
        return view('fees.index', compact('fees'));
    }

    public function create()
    {
        $students = Student::all();
        return view('fees.create', compact('students'));
    }

    public function store(Request $request)
    {
        $fee = new Fee();
        $fee->student_id = $request->student_id;
        $fee->fee_type = $request->fee_type;
        $fee->amount = $request->amount;
        $fee->due_date = $request->due_date;
        $fee->payment_date = $request->payment_date;
        $fee->transaction_id = $request->transaction_id;
        $fee->payment_method = $request->payment_method;
        $fee->status = $request->status;
        $fee->semester = $request->semester;
        $fee->remarks = $request->remarks;
        $fee->save();

        return redirect()->route('fees.index');
    }

    public function edit(Fee $fee)
    {
        $students = Student::all();
        return view('fees.edit', compact('fee', 'students'));
    }

    public function update(Request $request, Fee $fee)
    {
        $fee->student_id = $request->student_id;
        $fee->fee_type = $request->fee_type;
        $fee->amount = $request->amount;
        $fee->due_date = $request->due_date;
        $fee->payment_date = $request->payment_date;
        $fee->transaction_id = $request->transaction_id;
        $fee->payment_method = $request->payment_method;
        $fee->status = $request->status;
        $fee->semester = $request->semester;
        $fee->remarks = $request->remarks;
        $fee->save();

        return redirect()->route('fees.index');
    }

    public function destroy(Fee $fee)
    {
        $fee->delete();

        return redirect()->route('fees.index');
    }
}
