@extends('layouts.dashboard')

@section('content')
<style>
    .glass-card {
        background: rgba(12, 20, 35, 0.75);
        backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 1.5rem;
        padding: 2rem;
    }
    .table-custom {
        background-color: transparent;
        color: var(--text-primary);
    }
    .table-custom thead th {
        background-color: rgba(255, 255, 255, 0.05);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
        font-weight: 600;
        color: var(--text-primary);
    }
    .table-custom tbody tr {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    .table-custom tbody tr:last-child {
        border-bottom: none;
    }
    .table-custom tbody td {
        vertical-align: middle;
        padding: 1rem;
    }
    .table-custom tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.03);
    }
    .btn-action {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: var(--text-primary);
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }
    .btn-action:hover {
        background: var(--accent-color);
        border-color: var(--accent-color);
        color: white;
        transform: scale(1.1);
    }
    .btn-success-custom {
        background: linear-gradient(135deg, #10B981, #059669);
        border: none;
        color: white;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        border-radius: 2rem;
        transition: all 0.2s;
    }
    .btn-success-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(5, 150, 105, 0.3);
    }
    .badge-present {
        background: linear-gradient(135deg, #10B981, #059669);
        color: white;
        padding: 0.4rem 0.9rem;
        border-radius: 2rem;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .badge-absent {
        background: linear-gradient(135deg, #EF4444, #DC2626);
        color: white;
        padding: 0.4rem 0.9rem;
        border-radius: 2rem;
        font-size: 0.75rem;
        font-weight: 600;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 style="font-weight: 700;">Attendance Records</h1>
    <a href="{{ route('attendances.create') }}" class="btn btn-success-custom">
        <i class="fas fa-plus-circle me-2"></i> Mark Attendance
    </a>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Check-In</th>
                    <th>Check-Out</th>
                    <th>Late</th>
                    <th>Remarks</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($attendances as $attendance)
                    <tr>
                        <td>{{ $attendance->student->first_name ?? 'N/A' }} {{ $attendance->student->last_name ?? '' }}</td>
                        <td>{{ \Carbon\Carbon::parse($attendance->date)->format('M d, Y') }}</td>
                        <td>
                            @if($attendance->status == 'present')
                                <span class="badge-present"><i class="fas fa-check-circle me-1"></i> Present</span>
                            @elseif($attendance->status == 'absent')
                                <span class="badge-absent"><i class="fas fa-times-circle me-1"></i> Absent</span>
                            @elseif($attendance->status == 'late')
                                <span class="badge" style="background: linear-gradient(135deg, #FBBF24, #F59E0B); color: white; padding: 0.4rem 0.9rem; border-radius: 2rem; font-size: 0.75rem; font-weight: 600;"><i class="fas fa-clock me-1"></i> Late</span>
                            @else
                                <span class="badge" style="background: linear-gradient(135deg, #A78BFA, #8B5CF6); color: white; padding: 0.4rem 0.9rem; border-radius: 2rem; font-size: 0.75rem; font-weight: 600;"><i class="fas fa-suitcase-rolling me-1"></i> Leave</span>
                            @endif
                        </td>
                        <td>{{ $attendance->check_in_time ? date('H:i', strtotime($attendance->check_in_time)) : '-' }}</td>
                        <td>{{ $attendance->check_out_time ? date('H:i', strtotime($attendance->check_out_time)) : '-' }}</td>
                        <td>
                            @if($attendance->late_minutes > 0)
                                <span style="color: #FBBF24;"><i class="fas fa-hourglass-end me-1"></i>{{ $attendance->late_minutes }}m</span>
                            @elseif($attendance->early_leave_minutes > 0)
                                <span style="color: #F59E0B;"><i class="fas fa-hourglass-start me-1"></i>{{ $attendance->early_leave_minutes }}m</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td><small class="text-muted">{{ $attendance->remarks ? substr($attendance->remarks, 0, 20) . '...' : '-' }}</small></td>
                        <td class="text-center">
                            <a href="{{ route('attendances.show', $attendance->id) }}" class="btn-action" title="View"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('attendances.edit', $attendance->id) }}" class="btn-action" title="Edit"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('attendances.destroy', $attendance->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action" title="Delete" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <h4 class="text-muted">No attendance records found.</h4>
                            <p class="text-muted">Get started by marking attendance.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection