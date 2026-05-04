@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 style="font-weight: 700;">Edit Profile</h1>
    <a href="{{ route('profile.show') }}" class="btn btn-secondary-custom"><i class="fas fa-arrow-left me-2"></i>Back</a>
</div>

<div class="glass-card">
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control form-control-custom" value="{{ $user->name }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control form-control-custom" value="{{ $user->email }}" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control form-control-custom" value="{{ $user->phone ?? '' }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Role</label>
                <input type="text" class="form-control form-control-custom" value="{{ $user->role ?? 'Staff' }}" disabled>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Avatar</label>
                <input type="file" name="avatar" class="form-control form-control-custom">
                @if($user->avatar)
                    <div class="mt-2">
                        <img src="{{ $user->avatar }}" alt="avatar" style="width:80px; height:80px; object-fit:cover; border-radius:8px;">
                    </div>
                @endif
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2">
            <button class="btn btn-primary-custom" type="submit"><i class="fas fa-check me-2"></i>Save</button>
        </div>
    </form>
</div>
@endsection