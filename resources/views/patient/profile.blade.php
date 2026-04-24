@extends('patient.layout.app')

@section('title', 'Patient Dashboard')

@section('content')

<style>
    :root {
        --primary-color: #4f6ef7;
        --secondary-color: #6c757d;
        --light-bg: #f6f8fc;
        --border-radius: 12px;
    }

    body {
        background: var(--light-bg);
    }

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .page-title {
        color: #222;
        font-weight: 700;
        margin: 0;
        font-size: 1.8rem;
    }

    .back-button {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background-color: white;
        border: 1px solid #e5e7eb;
        color: #444;
        padding: 0.6rem 1.2rem;
        border-radius: 30px;
        font-weight: 500;
        transition: all 0.2s;
        text-decoration: none;
    }

    .back-button:hover {
        background-color: #f1f3f9;
    }

    .profile-card {
        border-radius: var(--border-radius);
        background-color: white;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
        border: none;
        margin-bottom: 2rem;
    }

    .card-header {
        background: transparent;
        color: #222;
        padding: 1.2rem 1.5rem;
        font-weight: 600;
        border-bottom: 1px solid #eee;
    }

    .profile-card .card-body {
        padding: 1.8rem;
    }

    .form-group {
        margin-bottom: 1.3rem;
    }

    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 0.4rem;
        font-size: 0.9rem;
    }

    .form-control {
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        padding: 0.7rem 0.9rem;
        background-color: #fafafa;
        font-size: 0.9rem;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        background-color: white;
        box-shadow: 0 0 0 0.15rem rgba(79, 110, 247, 0.15);
    }

    textarea.form-control {
        resize: none;
    }

    .save-button {
        background-color: var(--primary-color);
        color: white;
        border: none;
        border-radius: 30px;
        padding: 0.65rem 1.4rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: all 0.2s;
    }

    .save-button:hover {
        background-color: #3d57d9;
    }

    .cancel-button {
        background-color: white;
        color: #666;
        border: 1px solid #ddd;
        border-radius: 30px;
        padding: 0.65rem 1.4rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        text-decoration: none;
    }

    .cancel-button:hover {
        background-color: #f3f4f6;
    }

    .form-buttons {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .password-change-section {
        margin-top: 2rem;
        border-top: 1px dashed #e5e7eb;
        padding-top: 1.5rem;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .back-button {
            width: 100%;
            justify-content: center;
        }

        .form-buttons {
            flex-direction: column;
        }

        .save-button,
        .cancel-button {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="container py-5">
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Profile</h1>
            <p class="text-muted mb-0">Update your personal information</p>
        </div>
        <a href="{{ route('patient.dashboard') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Back to Dashboard
        </a>
    </div>

    <form action="{{route('patient.profile.update', $profile['id'] )}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="profile-card">
            <div class="card-header">
                Personal Information
            </div>
            <div class="card-body">

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="patientId" class="form-label">Patient ID</label>
                            <input type="text" class="form-control" id="patientId" value="{{ $profile['id'] }}" readonly>
                            <small class="text-muted">Cannot be changed</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="fullName" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="fullName" name="name" value="{{ $profile['name'] }}" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ $profile['email'] ?? '' }}" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="contact" class="form-label">Contact Number</label>
                            <input type="tel" class="form-control" id="contact" name="contact" value="{{ $profile['contact'] }}" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="dob" class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" id="dob" name="date_of_birth" value="{{ $profile['dob'] ?? '' }}" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="gender" class="form-label">Gender</label>
                            <select class="form-control" id="gender" name="gender" required>
                                <option value="Male" {{ $profile['gender']=='Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ $profile['gender']=='Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ $profile['gender']=='Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="3" required>{{ $profile['address'] }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control" id="city" name="city" value="{{ $profile['city'] }}" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-buttons">
            <a href="{{ route('patient.dashboard') }}" class="cancel-button">
                <i class="fas fa-times"></i>
                Cancel
            </a>
            <button type="submit" class="save-button">
                <i class="fas fa-save"></i>
                Save Changes
            </button>
        </div>
    </form>

    <form method="POST" action="{{ route('patient.change.password') }}">
        @csrf
        <div class="profile-card password-change-section">
            <div class="card-header">
                Change Password
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">Leave blank if you don’t want to change password</p>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="currentPassword" class="form-label">Current Password</label>
                        <input type="password" class="form-control" id="currentPassword" name="current_password">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="newPassword" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="newPassword" name="new_password">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirmPassword" name="new_password_confirmation">
                    </div>
                </div>
            </div>
        </div>

        <div class="text-end mt-3">
            <button type="submit" class="save-button">Update Password</button>
        </div>
    </form>
</div>
@endsection