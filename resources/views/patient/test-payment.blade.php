@extends('patient.layout.app')

@section('title', 'Patient Dashboard - Payment')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">

            <div class="card shadow-sm border-0">

                <!-- Header -->
                <div class="card-header bg-primary text-white text-center py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-credit-card me-2"></i>
                        Complete Your Payment
                    </h5>
                </div>

                <!-- Body -->
                <div class="card-body p-4">

                    <!-- Alerts -->
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Payment Info -->
                    <ul class="list-group mb-4">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Payment Status</span>
                            <span class="badge bg-warning text-dark">Pending</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Payment ID</span>
                            <strong>{{ $payment->payment_id }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Date</span>
                            <span>{{ date('d M, Y') }}</span>
                        </li>
                    </ul>

                    <!-- Logo -->
                    <div class="text-center mb-4">
                        @if($franchiseImage)
                            <img src="{{ asset('storage/' . $franchiseImage) }}"
                                 class="img-thumbnail"
                                 style="max-width: 100px;">
                        @else
                            <div class="border rounded d-flex align-items-center justify-content-center mx-auto"
                                 style="width: 100px; height: 100px;">
                                <i class="fas fa-hospital text-muted fs-2"></i>
                            </div>
                        @endif
                    </div>

                    <!-- Amount -->
                    <div class="text-center mb-4">
                        <p class="text-muted mb-1">Amount to Pay</p>
                        <h3 class="fw-bold text-primary">
                            ₹{{ number_format($payment->amount, 2) }}
                        </h3>
                    </div>

                    <!-- Form -->
                    <form method="POST" action="{{ route('confirm.payment', $payment->payment_id) }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-receipt me-1"></i> Transaction ID
                            </label>

                            <input type="text"
                                   name="Transaction_id"
                                   class="form-control"
                                   placeholder="Enter transaction ID"
                                   required>

                            <div class="form-text">
                                Enter the payment transaction/reference ID
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check-circle me-1"></i>
                                Confirm Payment
                            </button>

                            <a href="{{ route('patient.dashboard') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i>
                                Back to Dashboard
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Footer -->
                <div class="card-footer text-center bg-light">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt me-1"></i>
                        Secure & encrypted payment
                    </small>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection