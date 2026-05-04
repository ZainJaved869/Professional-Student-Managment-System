@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 style="font-weight: 700;">My Profile</h1>
    <a href="{{ route('profile.edit') }}" class="btn btn-primary-custom"><i class="fas fa-edit me-2"></i>Edit Profile</a>
</div>

<div class="glass-card">
    <div class="row">
        <div class="col-md-4 text-center">
            <img src="{{ $user->avatar ?? asset('avatar-placeholder.png') }}" alt="avatar" style="width:160px; height:160px; object-fit:cover; border-radius:12px;">
            <h4 class="mt-3">{{ $user->name }}</h4>
            <p class="text-muted">{{ $user->role ?? 'Staff' }}</p>
        </div>
        <div class="col-md-8">
            <h5 class="mb-3">Contact Information</h5>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Phone:</strong> {{ $user->phone ?? '-' }}</p>

            <hr style="border-color: rgba(255,255,255,0.06);">
            <h5 class="mb-3">About</h5>
            <p class="text-muted">{{ $user->bio ?? 'No biography provided.' }}</p>
        </div>
    </div>
</div>
@endsection