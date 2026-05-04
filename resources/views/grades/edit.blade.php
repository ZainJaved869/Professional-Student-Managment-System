@extends('layouts.dashboard')

@section('content')
<style>
    .glass-card {
        background: rgba(12, 20, 35, 0.75);
        backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 1.5rem;
        padding: 2.5rem;
    }
    .form-control-custom {
        background-color: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: var(--text-primary);
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        transition: all 0.2s;
    }
    .form-control-custom:focus {
        background-color: rgba(255, 255, 255, 0.1);
        border-color: var(--accent-color);
        box-shadow: 0 0 0 3px var(--accent-glow);
        color: var(--text-primary);
    }
    .form-label {
        font-weight: 600;
        color: var(--text-secondary);
    }
    .btn-primary-custom {
        background: linear-gradient(135deg, #7C3AED, #3B82F6);
        border: none;
        color: white;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        border-radius: 2rem;
        transition: all 0.2s;
    }
    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(124, 58, 237, 0.3);
    }
    .btn-secondary-custom {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: var(--text-primary);
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        border-radius: 2rem;
        transition: all 0.2s;
    }
    .btn-secondary-custom:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.3);
    }
    .form-control-custom option {
        background-color: #1a1a2e;
        color: white;
        padding: 0.5rem;
    }
    .form-control-custom option:hover {
        background-color: #7C3AED;
        color: white;
    }
    .form-control-custom option:checked {
        background: linear-gradient(135deg, #7C3AED, #3B82F6);
        color: white;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 style="font-weight: 700;">Edit Grade</h1>
    <a href="{{ route('grades.index') }}" class="btn btn-secondary-custom">
        <i class="fas fa-arrow-left me-2"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="glass-card">
            <form action="{{ route('grades.update', $grade->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="student_id" class="form-label">Student</label>
                        <select name="student_id" id="student_id" class="form-control form-control-custom" required>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}" {{ $grade->student_id == $student->id ? 'selected' : '' }}>{{ $student->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="course_id" class="form-label">Course</label>
                        <select name="course_id" id="course_id" class="form-control form-control-custom" required>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" {{ $grade->course_id == $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" name="subject" id="subject" class="form-control form-control-custom" value="{{ $grade->subject ?? '' }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="semester" class="form-label">Semester/Term</label>
                        <input type="text" name="semester" id="semester" class="form-control form-control-custom" value="{{ $grade->semester ?? '' }}" placeholder="e.g., Semester 1, Q1">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="marks" class="form-label">Marks Obtained</label>
                        <input type="number" name="marks" id="marks" class="form-control form-control-custom" value="{{ $grade->marks ?? '' }}" step="0.01">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="total_marks" class="form-label">Total Marks</label>
                        <input type="number" name="total_marks" id="total_marks" class="form-control form-control-custom" value="{{ $grade->total_marks ?? '' }}" step="0.01">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="percentage" class="form-label">Percentage (%)</label>
                        <input type="number" name="percentage" id="percentage" class="form-control form-control-custom" value="{{ $grade->percentage ?? '' }}" step="0.01">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="grade" class="form-label">Grade</label>
                        <input type="text" name="grade" id="grade" class="form-control form-control-custom" value="{{ $grade->grade }}" placeholder="e.g., A, B+, Excellent" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="date" class="form-label">Date</label>
                        <input type="date" name="date" id="date" class="form-control form-control-custom" value="{{ $grade->date ?? '' }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="remarks" class="form-label">Remarks</label>
                    <textarea name="remarks" id="remarks" class="form-control form-control-custom" rows="3" placeholder="Additional notes or comments">{{ $grade->remarks ?? '' }}</textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fas fa-check me-2"></i> Update Grade
                    </button>
                    <a href="{{ route('grades.index') }}" class="btn btn-secondary-custom">
                        <i class="fas fa-times me-2"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
@endpush
