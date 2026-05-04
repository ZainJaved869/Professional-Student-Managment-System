@extends('layouts.dashboard')

@section('content')
<style>
    .glass-card {
        background: rgba(12, 20, 35, 0.75);
        backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 1.5rem;
        padding: 2.5rem;
        max-width: 900px;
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
    <h1 style="font-weight: 700;">Edit Teacher</h1>
    <a href="{{ route('teachers.index') }}" class="btn btn-secondary-custom">
        <i class="fas fa-arrow-left me-2"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="glass-card">
            <form action="{{ route('teachers.update', $teacher->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <h5 class="mb-3" style="color: #A5F3FC;"><i class="fas fa-user me-2"></i>Personal Information</h5>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" name="first_name" id="first_name" class="form-control form-control-custom" value="{{ $teacher->first_name ?? '' }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" name="last_name" id="last_name" class="form-control form-control-custom" value="{{ $teacher->last_name ?? '' }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control form-control-custom" value="{{ $teacher->email ?? '' }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="tel" name="phone" id="phone" class="form-control form-control-custom" value="{{ $teacher->phone ?? '' }}">
                    </div>
                </div>

                <h5 class="mb-3 mt-4" style="color: #A5F3FC;"><i class="fas fa-briefcase me-2"></i>Professional Information</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="department" class="form-label">Department</label>
                        <select name="department" id="department" class="form-control form-control-custom" required>
                            <option value="">Select Department</option>
                            <option value="Mathematics" {{ $teacher->department == 'Mathematics' ? 'selected' : '' }}>Mathematics</option>
                            <option value="Science" {{ $teacher->department == 'Science' ? 'selected' : '' }}>Science</option>
                            <option value="English" {{ $teacher->department == 'English' ? 'selected' : '' }}>English</option>
                            <option value="History" {{ $teacher->department == 'History' ? 'selected' : '' }}>History</option>
                            <option value="Arts" {{ $teacher->department == 'Arts' ? 'selected' : '' }}>Arts</option>
                            <option value="Physical Education" {{ $teacher->department == 'Physical Education' ? 'selected' : '' }}>Physical Education</option>
                            <option value="Computer Science" {{ $teacher->department == 'Computer Science' ? 'selected' : '' }}>Computer Science</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="subject_specialization" class="form-label">Subject Specialization</label>
                        <input type="text" name="subject_specialization" id="subject_specialization" class="form-control form-control-custom" value="{{ $teacher->subject_specialization ?? '' }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="qualification" class="form-label">Qualification</label>
                        <input type="text" name="qualification" id="qualification" class="form-control form-control-custom" value="{{ $teacher->qualification ?? '' }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="employment_status" class="form-label">Employment Status</label>
                        <select name="employment_status" id="employment_status" class="form-control form-control-custom" required>
                            <option value="active" {{ $teacher->employment_status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $teacher->employment_status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="hire_date" class="form-label">Hire Date</label>
                        <input type="date" name="hire_date" id="hire_date" class="form-control form-control-custom" value="{{ $teacher->hire_date ?? '' }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="bio" class="form-label">Biography</label>
                    <textarea name="bio" id="bio" class="form-control form-control-custom" rows="3">{{ $teacher->bio ?? '' }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="avatar" class="form-label">Avatar (optional)</label>
                    <input type="file" name="avatar" id="avatar" class="form-control form-control-custom">
                    @if($teacher->avatar)
                        <div class="mt-2"><img src="{{ asset('storage/'.$teacher->avatar) }}" alt="avatar" style="width:80px; height:80px; object-fit:cover; border-radius:8px;"></div>
                    @endif
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fas fa-check me-2"></i> Update Teacher
                    </button>
                    <a href="{{ route('teachers.index') }}" class="btn btn-secondary-custom">
                        <i class="fas fa-times me-2"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
@endpush
