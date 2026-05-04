@extends('layouts.dashboard')

@section('content')
<style>
    .glass-card {
        background: rgba(12, 20, 35, 0.75);
        backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 1.5rem;
        padding: 2.5rem;
        margin-bottom: 2rem;
    }
    .info-section {
        margin-bottom: 2rem;
    }
    .info-section h5 {
        color: #A5F3FC;
        font-weight: 600;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid rgba(165, 243, 252, 0.3);
    }
    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    .info-row:last-child {
        border-bottom: none;
    }
    .info-label {
        color: #94A3B8;
        font-weight: 600;
        min-width: 150px;
    }
    .info-value {
        color: #EFF3F8;
        font-weight: 500;
        text-align: right;
    }
    .badge-present {
        background: linear-gradient(135deg, #10B981, #059669);
        color: white;
        padding: 0.4rem 0.9rem;
        border-radius: 2rem;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }
    .badge-absent {
        background: linear-gradient(135deg, #EF4444, #DC2626);
        color: white;
        padding: 0.4rem 0.9rem;
        border-radius: 2rem;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }
    .badge-late {
        background: linear-gradient(135deg, #FBBF24, #F59E0B);
        color: white;
        padding: 0.4rem 0.9rem;
        border-radius: 2rem;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }
    .badge-leave {
        background: linear-gradient(135deg, #A78BFA, #8B5CF6);
        color: white;
        padding: 0.4rem 0.9rem;
        border-radius: 2rem;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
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
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 style="font-weight: 700;"><i class="fas fa-clipboard-check me-2"></i>Attendance Record Details</h1>
    <div style="display: flex; gap: 1rem;">
        <a href="{{ route('attendances.edit', $attendance->id) }}" class="btn btn-primary-custom">
            <i class="fas fa-edit me-2"></i> Edit This Record
        </a>
        <a href="{{ route('attendances.index') }}" class="btn btn-secondary-custom">
            <i class="fas fa-arrow-left me-2"></i> Back to List
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="glass-card">
            <!-- Student Information -->
            <div class="info-section">
                <h5><i class="fas fa-user me-2"></i>Student Information</h5>
                <div class="info-row">
                    <span class="info-label">Name:</span>
                    <span class="info-value">{{ $attendance->student->first_name }} {{ $attendance->student->last_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Student ID:</span>
                    <span class="info-value">{{ $attendance->student->student_id }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">{{ $attendance->student->email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone:</span>
                    <span class="info-value">{{ $attendance->student->phone ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Gender:</span>
                    <span class="info-value">{{ ucfirst($attendance->student->gender ?? 'N/A') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Roll Number:</span>
                    <span class="info-value">{{ $attendance->student->roll_number ?? 'N/A' }}</span>
                </div>
            </div>

            <!-- Attendance Details -->
            <div class="info-section">
                <h5><i class="fas fa-calendar-check me-2"></i>Attendance Details</h5>
                <div class="info-row">
                    <span class="info-label">Attendance ID:</span>
                    <span class="info-value">{{ $attendance->attendance_id ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Date:</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($attendance->date)->format('l, F j, Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status:</span>
                    <span class="info-value">
                        @if($attendance->status == 'present')
                            <span class="badge-present"><i class="fas fa-check-circle me-1"></i> Present</span>
                        @elseif($attendance->status == 'absent')
                            <span class="badge-absent"><i class="fas fa-times-circle me-1"></i> Absent</span>
                        @elseif($attendance->status == 'late')
                            <span class="badge-late"><i class="fas fa-clock me-1"></i> Late</span>
                        @else
                            <span class="badge-leave"><i class="fas fa-suitcase-rolling me-1"></i> Leave</span>
                        @endif
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Is Holiday:</span>
                    <span class="info-value">
                        @if($attendance->is_holiday)
                            <span style="color: #10B981;"><i class="fas fa-check-circle me-1"></i> Yes</span>
                        @else
                            <span style="color: #94A3B8;"><i class="fas fa-times-circle me-1"></i> No</span>
                        @endif
                    </span>
                </div>
            </div>

            <!-- Time Information -->
            <div class="info-section">
                <h5><i class="fas fa-clock me-2"></i>Time Information</h5>
                <div class="info-row">
                    <span class="info-label">Check-In Time:</span>
                    <span class="info-value">
                        @if($attendance->check_in_time)
                            <span style="color: #10B981; font-weight: 600;"><i class="fas fa-sign-in-alt me-1"></i>{{ date('h:i A', strtotime($attendance->check_in_time)) }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Check-Out Time:</span>
                    <span class="info-value">
                        @if($attendance->check_out_time)
                            <span style="color: #EF4444; font-weight: 600;"><i class="fas fa-sign-out-alt me-1"></i>{{ date('h:i A', strtotime($attendance->check_out_time)) }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Late Minutes:</span>
                    <span class="info-value">
                        @if($attendance->late_minutes > 0)
                            <span style="color: #FBBF24;"><i class="fas fa-hourglass-end me-1"></i>{{ $attendance->late_minutes }} minutes</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Early Leave Minutes:</span>
                    <span class="info-value">
                        @if($attendance->early_leave_minutes > 0)
                            <span style="color: #F59E0B;"><i class="fas fa-hourglass-start me-1"></i>{{ $attendance->early_leave_minutes }} minutes</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </span>
                </div>
            </div>

            <!-- Remarks -->
            <div class="info-section">
                <h5><i class="fas fa-note-sticky me-2"></i>Remarks</h5>
                <div style="background: rgba(255, 255, 255, 0.03); border-left: 3px solid #A5F3FC; padding: 1rem; border-radius: 0.5rem;">
                    <div style="color: #EFF3F8; white-space: pre-wrap; line-height: 1.5; font-size: 0.98rem;">
                        {!! nl2br(e($attendance->remarks ?? '-')) !!}
                    </div>
                </div>
                <div style="margin-top:0.5rem;"><small style="color: #94A3B8;">Raw: {{ $attendance->remarks === null ? 'NULL' : '\'' . str_replace("\n", '\\n', $attendance->remarks) . '\'' }}</small></div>
            </div>

            <!-- Timestamps -->
            <div class="info-section" style="margin-bottom: 0;">
                <h5><i class="fas fa-hourglass-end me-2"></i>Record Timestamps</h5>
                <div class="info-row">
                    <span class="info-label">Created:</span>
                    <span class="info-value">{{ $attendance->created_at->format('M d, Y h:i A') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Last Updated:</span>
                    <span class="info-value">{{ $attendance->updated_at->format('M d, Y h:i A') }}</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-center gap-3 mt-4" style="padding-top: 2rem; border-top: 2px solid rgba(165, 243, 252, 0.2);">
                <a href="{{ route('attendances.edit', $attendance->id) }}" class="btn btn-primary-custom" style="font-size: 1.05rem;">
                    <i class="fas fa-pen-to-square me-2"></i> Edit This Record
                </a>
                <a href="{{ route('attendances.index') }}" class="btn btn-secondary-custom" style="font-size: 1.05rem;">
                    <i class="fas fa-arrow-left me-2"></i> Back to List
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
