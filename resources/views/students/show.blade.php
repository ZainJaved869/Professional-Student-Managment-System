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
    .profile-image {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid rgba(255, 255, 255, 0.2);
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
    <h1 style="font-weight: 700;">Student Details</h1>
    <div>
        <a href="{{ route('students.index') }}" class="btn btn-secondary-custom me-2">
            <i class="fas fa-arrow-left me-2"></i> Back to List
        </a>
        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary-custom">
            <i class="fas fa-edit me-2"></i> Edit Student
        </a>
    </div>
</div>

<div class="glass-card">
    <div class="row">
        <div class="col-md-3 text-center">
            <img src="{{ $student->profile_image ? asset('storage/' . $student->profile_image) : 'https://via.placeholder.com/150' }}" alt="Profile Image" class="profile-image mb-3">
            <h3 class="mb-0">{{ $student->first_name }} {{ $student->last_name }}</h3>
            <p class="text-muted">{{ $student->student_id }}</p>
        </div>
        <div class="col-md-9">
            <h4>Personal Information</h4>
            <hr class="my-3" style="border-color: rgba(255,255,255,0.2);">
            <div class="row">
                <div class="col-md-6 detail-item"><span class="detail-label">Email:</span> <span class="detail-value">{{ $student->email }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Phone:</span> <span class="detail-value">{{ $student->phone }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Gender:</span> <span class="detail-value">{{ $student->gender }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Date of Birth:</span> <span class="detail-value">{{ $student->date_of_birth }}</span></div>
                <div class="col-md-12 detail-item"><span class="detail-label">Address:</span> <span class="detail-value">{{ $student->address }}, {{ $student->city }}, {{ $student->country }}</span></div>
            </div>

            <h4 class="mt-4">Academic Information</h4>
            <hr class="my-3" style="border-color: rgba(255,255,255,0.2);">
            <div class="row">
                <div class="col-md-6 detail-item"><span class="detail-label">Course ID:</span> <span class="detail-value">{{ $student->course_id }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Class ID:</span> <span class="detail-value">{{ $student->class_id }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Section:</span> <span class="detail-value">{{ $student->section }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Roll Number:</span> <span class="detail-value">{{ $student->roll_number }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Admission Date:</span> <span class="detail-value">{{ $student->admission_date }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Status:</span> <span class="detail-value text-capitalize badge bg-success">{{ $student->status }}</span></div>
            </div>

            <h4 class="mt-4">Guardian Information</h4>
            <hr class="my-3" style="border-color: rgba(255,255,255,0.2);">
            <div class="row">
                <div class="col-md-6 detail-item"><span class="detail-label">Father's Name:</span> <span class="detail-value">{{ $student->father_name }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Mother's Name:</span> <span class="detail-value">{{ $student->mother_name }}</span></div>
                <div class="col-md-6 detail-item"><span class="detail-label">Guardian's Phone:</span> <span class="detail-value">{{ $student->guardian_phone }}</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
