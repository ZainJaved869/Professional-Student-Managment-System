@extends('layouts.dashboard')

@section('content')
<style>
    .glass-card {
        background: rgba(12, 20, 35, 0.75);
        backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 1.5rem;
        padding: 2.5rem;
        max-width: 800px;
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
    <h1 style="font-weight: 700;">Edit Attendance</h1>
    <a href="{{ route('attendances.index') }}" class="btn btn-secondary-custom">
        <i class="fas fa-arrow-left me-2"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="glass-card">
            <form action="{{ route('attendances.update', $attendance->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <!-- Basic Information Section -->
                <h5 class="mb-3" style="color: #A5F3FC;"><i class="fas fa-info-circle me-2"></i>Basic Information</h5>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="student_id" class="form-label">Student</label>
                            <select name="student_id" id="student_id" class="form-control form-control-custom" required>
                                <option value="">Select Student</option>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}" {{ $attendance->student_id == $student->id ? 'selected' : '' }}>{{ $student->first_name }} {{ $student->last_name }} ({{ $student->student_id }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="attendance_id" class="form-label">Attendance ID (Optional)</label>
                            <input type="text" name="attendance_id" id="attendance_id" class="form-control form-control-custom" placeholder="e.g., ATT-001" value="{{ $attendance->attendance_id ?? '' }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" name="date" id="date" class="form-control form-control-custom" value="{{ $attendance->date }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-control form-control-custom" required>
                                <option value="">Select Status</option>
                                <option value="present" {{ $attendance->status == 'present' ? 'selected' : '' }}>Present</option>
                                <option value="absent" {{ $attendance->status == 'absent' ? 'selected' : '' }}>Absent</option>
                                <option value="late" {{ $attendance->status == 'late' ? 'selected' : '' }}>Late</option>
                                <option value="leave" {{ $attendance->status == 'leave' ? 'selected' : '' }}>Leave</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Time Information Section -->
                <h5 class="mb-3 mt-4" style="color: #A5F3FC;"><i class="fas fa-clock me-2"></i>Time Information</h5>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="check_in_time" class="form-label">Check-In Time</label>
                            <input type="time" name="check_in_time" id="check_in_time" class="form-control form-control-custom" value="{{ $attendance->check_in_time ? date('H:i', strtotime($attendance->check_in_time)) : '' }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="check_out_time" class="form-label">Check-Out Time</label>
                            <input type="time" name="check_out_time" id="check_out_time" class="form-control form-control-custom" value="{{ $attendance->check_out_time ? date('H:i', strtotime($attendance->check_out_time)) : '' }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="late_minutes" class="form-label">Late Minutes</label>
                            <input type="number" name="late_minutes" id="late_minutes" class="form-control form-control-custom" min="0" value="{{ $attendance->late_minutes ?? 0 }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="early_leave_minutes" class="form-label">Early Leave Minutes</label>
                            <input type="number" name="early_leave_minutes" id="early_leave_minutes" class="form-control form-control-custom" min="0" value="{{ $attendance->early_leave_minutes ?? 0 }}">
                        </div>
                    </div>
                </div>

                <!-- Additional Information Section -->
                <h5 class="mb-3 mt-4" style="color: #A5F3FC;"><i class="fas fa-note-sticky me-2"></i>Additional Information</h5>
                
                <div class="mb-3">
                    <label for="remarks" class="form-label">Remarks (e.g., reason for absence)</label>
                    <textarea name="remarks" id="remarks" class="form-control form-control-custom" rows="3" placeholder="Enter any remarks...">{{ $attendance->remarks ?? '' }}</textarea>
                </div>

                <div class="mb-4">
                    <div class="form-check" style="display: flex; align-items: center; gap: 0.5rem;">
                        <input type="checkbox" name="is_holiday" id="is_holiday" value="1" class="form-check-input" style="width: 20px; height: 20px; cursor: pointer;" {{ $attendance->is_holiday ? 'checked' : '' }}>
                        <label for="is_holiday" class="form-check-label form-label" style="margin: 0; cursor: pointer;">
                            <i class="fas fa-calendar-days me-2"></i>Is Holiday
                        </label>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fas fa-save me-2"></i> Update Attendance
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection