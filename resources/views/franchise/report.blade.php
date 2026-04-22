@extends('franchise.layout.app')

@section('title', 'Franchise Dashboard')

@section('content')
<div class="container py-4">
    <h3 class="fw-semibold text-dark mb-1">Diagnostic Reports</h3>
    <p class="text-muted small mb-4">View and manage patient test reports and release information</p>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Appointment Code</th>
                            <th>Patient Information</th>
                            <th>Diagnostic Test</th>
                            <th>Payment Details</th>
                            <th>Scheduled Date & Time</th>
                            <th>Report Released On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $appt)
                        <tr>
                            <td class="fw-semibold text-primary">{{ $appt->appointment_id }}</td>
                            <td>
                                <strong>{{ $appt->patient->name ?? 'N/A' }}</strong><br>
                                <small class="text-muted">Patient ID: {{ $appt->patient_id }}</small>
                            </td>
                            <td>
                                {{ $appt->test->test_name ?? 'N/A' }}<br>
                                <small class="text-muted">Test Code: {{ $appt->test_id }}</small>
                            </td>
                            <td>
                                <span class="fw-medium">₹{{ $appt->payment->amount ?? '0.00' }}</span> <br>
                                <span
                                    class="badge bg-{{ $appt->payment->payment_status === 'successful' ? 'success' : ($appt->payment->payment_status === 'pending' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($appt->payment->payment_status ?? 'N/A') }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-medium">
                                    {{ \Carbon\Carbon::parse($appt->appointment_date)->format('d M Y') }}
                                </div>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($appt->appointment_date)->format('h:i A') }}
                                </small>
                            </td>
                            <td>
                                <div class="fw-medium">
                                    {{ $appt->report->created_at->format('d M Y') }}
                                </div>
                                <small class="text-muted">
                                    {{ $appt->report->created_at->format('h:i A') }}
                                </small>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <div class="col-md">
                                        <a class="btn btn-sm btn-outline-warning rounded-pill"
                                            href="{{ route('franchise.report.edit', $appt->report->id) }}">
                                            Update Report
                                        </a>
                                    </div>
                                    <div class="col-md">
                                        <a class="btn btn-sm btn-primary rounded-pill px-3"
                                            href="{{route('franchise.report.view', $appt->appointment_id )}}">
                                            View Details
                                        </a>

                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No Reports Available.</td>
                            <p class="text-muted small mb-0">No diagnostic reports have been generated yet</p>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: #f8fbff;
        transition: 0.2s ease;
    }
</style>

@endsection