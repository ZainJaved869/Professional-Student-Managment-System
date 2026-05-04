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
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 style="font-weight: 700;">Manage Grades</h1>
    <a href="{{ route('grades.create') }}" class="btn btn-success-custom">
        <i class="fas fa-plus-circle me-2"></i> Add New Grade
    </a>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Subject</th>
                    <th>Marks</th>
                    <th>Percentage</th>
                    <th>Grade</th>
                    <th>Semester</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($grades as $grade)
                    <tr style="color: white;">
                        <td>{{ $grade->student->name ?? 'N/A' }}</td>
                        <td>{{ $grade->course->name ?? 'N/A' }}</td>
                        <td>{{ $grade->subject ?? '-' }}</td>
                        <td>{{ $grade->marks ? $grade->marks . '/' . $grade->total_marks : '-' }}</td>
                        <td>{{ $grade->percentage ? $grade->percentage . '%' : '-' }}</td>
                        <td>{{ $grade->grade }}</td>
                        <td>{{ $grade->semester ?? '-' }}</td>
                        <td class="text-center">
                            <a href="{{ route('grades.edit', $grade->id) }}" class="btn-action" title="Edit"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('grades.destroy', $grade->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action" title="Delete" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">No grades found.</td>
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

