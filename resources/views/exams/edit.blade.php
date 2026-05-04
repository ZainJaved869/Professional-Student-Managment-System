@extends('layouts.dashboard')

@section('content')
<style>
    .glass-card {
        background: rgba(12, 20, 35, 0.75);
        backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 1.5rem;
        padding: 2.5rem;
        max-width: 900px;
        margin: 0 auto;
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
        color: white;
    }
    .form-control-custom option {
        background-color: #0f172a;
        color: white;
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
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 style="font-weight: 700;">Edit Exam</h1>
    <a href="{{ route('exams.index') }}" class="btn btn-secondary-custom">
        <i class="fas fa-arrow-left me-2"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="glass-card">
            <form action="{{ route('exams.update', $exam->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <h5 class="mb-3" style="color: #A5F3FC;"><i class="fas fa-file-alt me-2"></i>Basic Information</h5>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Exam Name</label>
                        <input type="text" name="name" id="name" class="form-control form-control-custom" value="{{ $exam->name ?? '' }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="course_id" class="form-label">Course</label>
                        <select name="course_id" id="course_id" class="form-control form-control-custom" required>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" {{ $exam->course_id == $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="exam_type" class="form-label">Exam Type</label>
                        <select name="exam_type" id="exam_type" class="form-control form-control-custom" required>
                            <option value="midterm" {{ $exam->exam_type == 'midterm' ? 'selected' : '' }}>Midterm</option>
                            <option value="final" {{ $exam->exam_type == 'final' ? 'selected' : '' }}>Final</option>
                            <option value="quiz" {{ $exam->exam_type == 'quiz' ? 'selected' : '' }}>Quiz</option>
                            <option value="assignment" {{ $exam->exam_type == 'assignment' ? 'selected' : '' }}>Assignment</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-control form-control-custom" required>
                            <option value="active" {{ $exam->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="cancelled" {{ $exam->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                </div>

                <h5 class="mb-3 mt-4" style="color: #A5F3FC;"><i class="fas fa-calendar me-2"></i>Schedule & Location</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="date" class="form-label">Date</label>
                        <input type="date" name="date" id="date" class="form-control form-control-custom" value="{{ $exam->date ?? '' }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="time" class="form-label">Time</label>
                        <input type="time" name="time" id="time" class="form-control form-control-custom" value="{{ $exam->time ?? '' }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="location" class="form-label">Location/Room</label>
                    <input type="text" name="location" id="location" class="form-control form-control-custom" value="{{ $exam->location ?? '' }}">
                </div>

                <h5 class="mb-3 mt-4" style="color: #A5F3FC;"><i class="fas fa-marks me-2"></i>Marking Details</h5>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="total_marks" class="form-label">Total Marks</label>
                        <input type="number" name="total_marks" id="total_marks" class="form-control form-control-custom" value="{{ $exam->total_marks ?? '' }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="passing_marks" class="form-label">Passing Marks</label>
                        <input type="number" name="passing_marks" id="passing_marks" class="form-control form-control-custom" value="{{ $exam->passing_marks ?? '' }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="duration" class="form-label">Duration (minutes)</label>
                        <input type="number" name="duration" id="duration" class="form-control form-control-custom" value="{{ $exam->duration ?? '' }}">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fas fa-check me-2"></i> Update Exam
                    </button>
                    <a href="{{ route('exams.index') }}" class="btn btn-secondary-custom">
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
