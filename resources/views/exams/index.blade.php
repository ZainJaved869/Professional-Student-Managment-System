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
        white-space: nowrap;
        text-align: left;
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
        word-break: break-word;
        white-space: normal;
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
    .badge-active {
        background: linear-gradient(135deg, #10B981, #059669);
        color: white;
        padding: 0.4rem 0.9rem;
        border-radius: 2rem;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .badge-cancelled {
        background: linear-gradient(135deg, #EF4444, #DC2626);
        color: white;
        padding: 0.4rem 0.9rem;
        border-radius: 2rem;
        font-size: 0.75rem;
        font-weight: 600;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 style="font-weight: 700;">Manage Exams</h1>
    <a href="{{ route('exams.create') }}" class="btn btn-success-custom">
        <i class="fas fa-plus-circle me-2"></i> Add New Exam
    </a>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Exam Name</th>
                    <th>Course</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Total Marks</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($exams as $exam)
                    <tr style="color: white;">
                        <td>{{ $exam->name ?? '-' }}</td>
                        <td>{{ $exam->course->name ?? 'N/A' }}</td>
                        <td>{{ $exam->exam_type ?? '-' }}</td>
                        <td>{{ $exam->date ? \Carbon\Carbon::parse($exam->date)->format('M d, Y') : '-' }}</td>
                        <td>{{ $exam->time ?? '-' }}</td>
                        <td>{{ $exam->total_marks ?? '-' }}</td>
                        <td>
                            @if($exam->status == 'active')
                                <span class="badge-active"><i class="fas fa-check-circle me-1"></i> Active</span>
                            @else
                                <span class="badge-cancelled"><i class="fas fa-times-circle me-1"></i> Cancelled</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('exams.edit', $exam->id) }}" class="btn-action" title="Edit"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('exams.destroy', $exam->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action" title="Delete" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <h4 class="text-muted">No exams found.</h4>
                            <p class="text-muted">Get started by adding a new exam.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
@endpush
