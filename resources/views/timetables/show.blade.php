@extends('layouts.dashboard')

@section('content')
<style>
    .glass-card {
        background: rgba(12, 20, 35, 0.75);
        backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 1.5rem;
        padding: 2.5rem;
        color: var(--text-light);
    }
    .detail-item {
        margin-bottom: 1rem;
    }
    .detail-label {
        font-weight: 600;
        color: var(--text-muted);
    }
    .detail-value {
        font-weight: 500;
        font-size: 1.1rem;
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
    <h1 style="font-weight: 700;">Timetable Details</h1>
    <div>
        <a href="{{ route('timetables.index') }}" class="btn btn-secondary-custom me-2">
            <i class="fas fa-arrow-left me-2"></i> Back to List
        </a>
        <a href="{{ route('timetables.edit', $timetable->id) }}" class="btn btn-primary-custom">
            <i class="fas fa-edit me-2"></i> Edit Timetable
        </a>
    </div>
</div>

<div class="glass-card">
    <div class="row">
        <div class="col-md-12">
            <h4>Timetable Information</h4>
            <hr class="my-3" style="border-color: rgba(255,255,255,0.2);">
            <div class="row">
                <div class="col-md-6 detail-item"><span class="detail-label">Course:</span> <span class="detail-value">{{ $timetable->course->name ?? 'N/A' }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Teacher:</span> <span class="detail-value">{{ $timetable->teacher->name ?? 'N/A' }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Day:</span> <span class="detail-value">{{ $timetable->day }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Time:</span> <span class="detail-value">{{ $timetable->time }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Room:</span> <span class="detail-value">{{ $timetable->room ?? '-' }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Semester:</span> <span class="detail-value">{{ $timetable->semester ?? '-' }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Section:</span> <span class="detail-value">{{ $timetable->section ?? '-' }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Status:</span> <span class="detail-value">{{ ucfirst($timetable->status ?? '-') }}</span></div>
                <div class="col-md-12 detail-item"><span class="detail-label">Notes:</span> <div class="detail-value"><small class="text-muted">{{ $timetable->notes ?? '-' }}</small></div></div>
            </div>
        </div>
    </div>
</div>
@endsection
