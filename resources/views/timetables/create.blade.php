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
    <h1 style="font-weight: 700;">Add New Timetable</h1>
    <a href="{{ route('timetables.index') }}" class="btn btn-secondary-custom">
        <i class="fas fa-arrow-left me-2"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="glass-card">
            <form action="{{ route('timetables.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="course_id" class="form-label">Course</label>
                    <select name="course_id" id="course_id" class="form-control form-control-custom" required>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label for="teacher_id" class="form-label">Teacher</label>
                    <select name="teacher_id" id="teacher_id" class="form-control form-control-custom" required>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label for="day" class="form-label">Day</label>
                    <select name="day" id="day" class="form-control form-control-custom" required>
                        <option value="">Select Day</option>
                        <option value="Monday">Monday</option>
                        <option value="Tuesday">Tuesday</option>
                        <option value="Wednesday">Wednesday</option>
                        <option value="Thursday">Thursday</option>
                        <option value="Friday">Friday</option>
                        <option value="Saturday">Saturday</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="time" class="form-label">Time</label>
                    <input type="time" name="time" id="time" class="form-control form-control-custom" required>
                </div>
                <div class="mb-4">
                    <label for="room" class="form-label">Room/Location</label>
                    <input type="text" name="room" id="room" class="form-control form-control-custom" placeholder="e.g., Room 101">
                </div>
                <div class="mb-4">
                    <label for="semester" class="form-label">Semester</label>
                    <input type="text" name="semester" id="semester" class="form-control form-control-custom" placeholder="e.g., Semester 1">
                </div>
                <div class="mb-4">
                    <label for="section" class="form-label">Section</label>
                    <input type="text" name="section" id="section" class="form-control form-control-custom" placeholder="e.g., A1">
                </div>
                <div class="mb-4">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-control form-control-custom" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea name="notes" id="notes" class="form-control form-control-custom" rows="3" placeholder="Additional notes..."></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-5">
                    <a href="{{ route('timetables.index') }}" class="btn btn-secondary-custom">
                        <i class="fas fa-times me-2"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fas fa-check me-2"></i> Save Timetable
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
