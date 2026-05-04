@extends('layouts.dashboard')

@section('content')
<style>
    .glass-card {
        background: rgba(12, 20, 35, 0.75);
        backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 1.5rem;
        padding: 2.5rem;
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
        color: var(--text-primary);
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
    <h1 style="font-weight: 700;">Edit Student</h1>
    <a href="{{ route('students.index') }}" class="btn btn-secondary-custom">
        <i class="fas fa-arrow-left me-2"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="glass-card">
            <form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" class="form-control form-control-custom" id="first_name" name="first_name" value="{{ $student->first_name }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" class="form-control form-control-custom" id="last_name" name="last_name" value="{{ $student->last_name }}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="student_id" class="form-label">Student ID</label>
                        <input type="text" class="form-control form-control-custom" id="student_id" name="student_id" value="{{ $student->student_id }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control form-control-custom" id="email" name="email" value="{{ $student->email }}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="gender" class="form-label">Gender</label>
                        <select class="form-control form-control-custom" id="gender" name="gender">
                            <option value="Male" {{ $student->gender == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ $student->gender == 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ $student->gender == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="date_of_birth" class="form-label">Date of Birth</label>
                        <input type="date" class="form-control form-control-custom" id="date_of_birth" name="date_of_birth" value="{{ $student->date_of_birth }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control form-control-custom" id="phone" name="phone" value="{{ $student->phone }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control form-control-custom" id="address" name="address" value="{{ $student->address }}">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="city" class="form-label">City</label>
                        <input type="text" class="form-control form-control-custom" id="city" name="city" value="{{ $student->city }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="country" class="form-label">Country</label>
                        <input type="text" class="form-control form-control-custom" id="country" name="country" value="{{ $student->country }}">
                    </div>
                </div>
                <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="course_id" class="form-label">Course ID</label>
                        <input type="number" class="form-control form-control-custom" id="course_id" name="course_id" value="{{ $student->course_id }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="class_id" class="form-label">Class ID</label>
                        <input type="number" class="form-control form-control-custom" id="class_id" name="class_id" value="{{ $student->class_id }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="section" class="form-label">Section</label>
                        <input type="text" class="form-control form-control-custom" id="section" name="section" value="{{ $student->section }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="roll_number" class="form-label">Roll Number</label>
                        <input type="text" class="form-control form-control-custom" id="roll_number" name="roll_number" value="{{ $student->roll_number }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="admission_date" class="form-label">Admission Date</label>
                        <input type="date" class="form-control form-control-custom" id="admission_date" name="admission_date" value="{{ $student->admission_date }}">
                    </div>
                </div>
                <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="father_name" class="form-label">Father's Name</label>
                        <input type="text" class="form-control form-control-custom" id="father_name" name="father_name" value="{{ $student->father_name }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="mother_name" class="form-label">Mother's Name</label>
                        <input type="text" class="form-control form-control-custom" id="mother_name" name="mother_name" value="{{ $student->mother_name }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="guardian_phone" class="form-label">Guardian's Phone</label>
                        <input type="text" class="form-control form-control-custom" id="guardian_phone" name="guardian_phone" value="{{ $student->guardian_phone }}">
                    </div>
                </div>
                <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="profile_image" class="form-label">Profile Image</label>
                        <input type="file" class="form-control form-control-custom" id="profile_image" name="profile_image">
                        @if($student->profile_image)
                            <img src="{{ asset('storage/' . $student->profile_image) }}" alt="Profile Image" width="100" class="mt-2">
                        @endif
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-control form-control-custom" id="status" name="status">
                            <option value="active" {{ $student->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $student->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="graduated" {{ $student->status == 'graduated' ? 'selected' : '' }}>Graduated</option>
                        </select>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-5">
                    <a href="{{ route('students.index') }}" class="btn btn-secondary-custom">
                        <i class="fas fa-times me-2"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fas fa-check me-2"></i> Update Student
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


