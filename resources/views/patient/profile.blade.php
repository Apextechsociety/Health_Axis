@extends('patient.layout.app')

@section('title', 'Patient Dashboard')

@section('content')

<div class="container py-5">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h2 class="fw-bold mb-1">Edit Profile</h2>
            <p class="text-muted mb-0">Update your personal information</p>
        </div>
        <a href="{{ route('patient.dashboard') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>

    <!-- Profile Form -->
    <form action="{{route('patient.profile.update', $profile['id'] )}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white fw-semibold">
                <i class="fas fa-user me-2 text-primary"></i>Personal Information
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Patient ID</label>
                        <input type="text" class="form-control bg-light" value="{{ $profile['id'] }}" readonly>
                        <small class="text-muted">Cannot be changed</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="name" value="{{ $profile['name'] }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" name="email" value="{{ $profile['email'] ?? '' }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Contact Number</label>
                        <input type="tel" class="form-control" name="contact" value="{{ $profile['contact'] }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" class="form-control" name="date_of_birth" value="{{ $profile['dob'] ?? '' }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Gender</label>
                        <select class="form-select" name="gender" required>
                            <option value="Male" {{ $profile['gender']=='Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ $profile['gender']=='Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ $profile['gender']=='Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="address" rows="3" required>{{ $profile['address'] }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">City</label>
                        <input type="text" class="form-control" name="city" value="{{ $profile['city'] }}" required>
                    </div>

                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="d-flex flex-wrap justify-content-end gap-2 mb-4">
            <a href="{{ route('patient.dashboard') }}" class="btn btn-light border">
                <i class="fas fa-times me-1"></i> Cancel
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i> Save Changes
            </button>
        </div>
    </form>

    <!-- Password Section -->
    <form method="POST" action="{{ route('patient.change.password') }}">
        @csrf

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-semibold">
                <i class="fas fa-lock me-2 text-warning"></i>Change Password
            </div>

            <div class="card-body">
                <p class="text-muted small mb-3">Leave blank if you don’t want to change password</p>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Current Password</label>
                        <input type="password" class="form-control" name="current_password">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">New Password</label>
                        <input type="password" class="form-control" name="new_password">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" name="new_password_confirmation">
                    </div>

                </div>
            </div>

            <div class="card-footer bg-white text-end">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check me-1"></i> Update Password
                </button>
            </div>
        </div>
    </form>
</div>
@endsection