@extends('franchise.layout.app')

@section('title', 'Franchise Dashboard')

@section('content')

<div class="container mt-4">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom"
            style="background: linear-gradient(180deg, #ffffff 0%, #f7fafd 100%);">
            <h4 class="mb-0 fw-semibold">Appointment Management</h4>
            <p class="text-muted small mb-0">Monitor and manage patient test appointments</p>
        </div>
        <div class="card-body">
            <!-- Simple status filters -->
            <div class="mb-3">
                <div class="btn-group" role="group">
                    <a href="{{ route('franchise.appoint') }}" class="btn btn-secondary active">All Appointments</a>
                    <a href="{{ route('franchise.pending.appoint') }}" class="btn btn-outline-warning">Pending</a>
                    <a href="{{ route('franchise.completed.appoint') }}" class="btn btn-outline-success">Completed</a>
                    <a href="{{ route('franchise.cancelled.appoint') }}" class="btn btn-outline-danger">Cancelled</a>
                </div>
            </div>

            <!-- Appointments table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Appointment Code</th>
                            <th>Patient Information</th>
                            <th>Diagnostic Test</th>
                            <th>Transaction ID</th>
                            <th>Scheduled Date & Time</th>
                            <th>Status</th>
                            <th>Booking Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $appointment)
                        <tr>
                            <td class="fw-medium text-primary">{{ $appointment->appointment_id }}</td>
                            <td>
                                <div class="fw-medium">
                                    <a href="{{ route('franchise.patient.show', $appointment->patient_id) }}" class="text-decoration-none fw-semibold text-dark">
                                        {{ $appointment->patient->name ?? 'N/A' }}
                                    </a>
                                </div>
                                <small class="text-muted">Patient ID: {{ $appointment->patient_id }}</small>
                            </td>

                            <td>
                                <div class="fw-medium">{{ $appointment->test->test_name ?? 'N/A' }}</div>
                                <small class="text-muted">Test Code: {{ $appointment->test_id }}</small>
                            </td>
                            <td><span class="fw-medium">{{ $appointment->payment->Transaction_id }}</span></td>
                            <td>
                                <div class="fw-medium">{{
                                    \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}</div>
                                <small class="text-muted">{{
                                    \Carbon\Carbon::parse($appointment->appointment_date)->format('h:i A') }}</small>
                            </td>
                            <td>
                                <span class="badge 
                                    {{ 
                                        $appointment->status === 'completed' ? 'bg-success-subtle text-success' : 
                                        ($appointment->status === 'pending' ? 'bg-warning-subtle text-warning' : 
                                        ($appointment->status === 'cancelled' ? 'bg-danger-subtle text-danger' : 'bg-secondary')) 
                                    }}">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($appointment->created_at)->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <p class="mb-0">No Appointments Available</p>
                                <p class="text-muted small">No patient appointments match the selected criteria</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .form-select-sm {
        width: 150px;
    }

    .table> :not(caption)>*>* {
        padding: 0.75rem 1rem;
    }

    .table-hover tbody tr:hover {
        background-color: #f8fbff;
        transition: 0.2s ease;
    }

    .bg-success-subtle {
        background-color: #e6f4ea;
    }

    .bg-warning-subtle {
        background-color: #fff8e1;
    }

    .bg-danger-subtle {
        background-color: #fdecea;
    }
</style>

@endsection