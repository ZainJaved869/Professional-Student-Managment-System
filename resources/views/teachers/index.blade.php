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
        width: 100%;
        table-layout: fixed;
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
    .badge-inactive {
        background: linear-gradient(135deg, #EF4444, #DC2626);
        color: white;
        padding: 0.4rem 0.9rem;
        border-radius: 2rem;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .table-custom thead th:nth-child(1) { width: 15%; min-width: 120px; }
    .table-custom thead th:nth-child(2) { width: 20%; min-width: 180px; }
    .table-custom thead th:nth-child(3) { width: 12%; min-width: 110px; }
    .table-custom thead th:nth-child(4) { width: 12%; min-width: 100px; }
    .table-custom thead th:nth-child(5) { width: 12%; min-width: 110px; }
    .table-custom thead th:nth-child(6) { width: 10%; min-width: 80px; }
    .table-custom thead th:nth-child(7) { width: 12%; min-width: 100px; }
    .table-custom thead th:nth-child(8) { width: 7%; min-width: 70px; }
    .table-custom tbody td:nth-child(1) { width: 15%; min-width: 120px; }
    .table-custom tbody td:nth-child(2) { width: 20%; min-width: 180px; }
    .table-custom tbody td:nth-child(3) { width: 12%; min-width: 110px; }
    .table-custom tbody td:nth-child(4) { width: 12%; min-width: 100px; }
    .table-custom tbody td:nth-child(5) { width: 12%; min-width: 110px; }
    .table-custom tbody td:nth-child(6) { width: 10%; min-width: 80px; }
    .table-custom tbody td:nth-child(7) { width: 12%; min-width: 100px; }
    .table-custom tbody td:nth-child(8) { width: 7%; min-width: 70px; }
    .table-responsive {
        overflow-x: auto;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 style="font-weight: 700;">Manage Teachers</h1>
    <a href="{{ route('teachers.create') }}" class="btn btn-success-custom">
        <i class="fas fa-plus-circle me-2"></i> Add New Teacher
    </a>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Subject</th>
                    <th>Qualification</th>
                    <th>Status</th>
                    <th>Hire Date</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($teachers as $teacher)
                    <tr style="color: white;">
                        <td>{{ $teacher->name ?? 'N/A' }}</td>
                        <td>{{ $teacher->email ?? '-' }}</td>
                        <td>{{ $teacher->department ?? '-' }}</td>
                        <td>{{ $teacher->subject_specialization ?? '-' }}</td>
                        <td>{{ $teacher->qualification ?? '-' }}</td>
                        <td>
                            @if($teacher->employment_status == 'active')
                                <span class="badge-active"><i class="fas fa-check-circle me-1"></i> Active</span>
                            @else
                                <span class="badge-inactive"><i class="fas fa-times-circle me-1"></i> Inactive</span>
                            @endif
                        </td>
                        <td>{{ $teacher->hire_date ? \Carbon\Carbon::parse($teacher->hire_date)->format('M d, Y') : '-' }}</td>
                        <td class="text-center">
                            <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn-action" title="Edit"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action" title="Delete" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <h4 class="text-muted">No teachers found.</h4>
                            <p class="text-muted">Get started by adding a new teacher.</p>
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
