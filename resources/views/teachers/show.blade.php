@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 style="font-weight: 700;">Teacher Profile</h1>
    <div>
        <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-primary-custom me-2"><i class="fas fa-edit me-2"></i>Edit</a>
        <a href="{{ route('teachers.index') }}" class="btn btn-secondary-custom">Back</a>
    </div>
</div>

<div class="glass-card">
    <div class="row">
        <div class="col-md-4 text-center">
            <img src="{{ $teacher->avatar ? asset('storage/'.$teacher->avatar) : asset('avatar-placeholder.png') }}" alt="avatar" style="width:180px; height:180px; object-fit:cover; border-radius:12px;">
            <h4 class="mt-3">{{ $teacher->name }}</h4>
            <p class="text-muted">{{ $teacher->department ?? 'Department' }}</p>
        </div>
        <div class="col-md-8">
            <h5 class="mb-3">Professional Details</h5>
            <p><strong>Subject:</strong> {{ $teacher->subject_specialization ?? '-' }}</p>
            <p><strong>Qualification:</strong> {{ $teacher->qualification ?? '-' }}</p>
            <p><strong>Employment Status:</strong> {{ ucfirst($teacher->employment_status ?? '-') }}</p>
            <p><strong>Hire Date:</strong> {{ $teacher->hire_date ? \Carbon\Carbon::parse($teacher->hire_date)->format('M d, Y') : '-' }}</p>
            <hr style="border-color: rgba(255,255,255,0.06);">
            <h5 class="mb-3">Biography</h5>
            <p class="text-muted">{{ $teacher->bio ?? '-' }}</p>
        </div>
    </div>
</div>
@endsection
