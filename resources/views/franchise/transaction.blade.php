@extends('franchise.layout.app')

@section('title', 'Franchise Dashboard')

@section('content')

<div class="container-fluid px-4 py-4">
    <!-- Header with stats cards -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Billing & Payment Overview</h4>
            <p class="text-muted mb-0">Monitor patient transactions, payment status, and billing records</p>
        </div>
        <div class="d-flex gap-2">
            <div class="input-group">
                <input type="text" class="form-control"
                    placeholder="Search by Appointment ID, Patient Name, or Transaction ID..." id="appointmentSearch">
                <button class="btn btn-outline-secondary" type="button">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                        <i class="fas fa-calendar-check text-primary fs-4"></i>
                    </div>
                    <div>
                        <h6 class="mb-0">Total Bookings</h6>
                        <h4 class="mb-0">{{ count($appointments) }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                        <i class="fas fa-check-circle text-success fs-4"></i>
                    </div>
                    <div>
                        <h6 class="mb-0">Successful Payments</h6>
                        <h4 class="mb-0">{{ $appointments->where('payment.payment_status', 'successful')->count() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3">
                        <i class="fas fa-clock text-warning fs-4"></i>
                    </div>
                    <div>
                        <h6 class="mb-0">Pending Payments</h6>
                        <h4 class="mb-0">{{ $appointments->where('payment.payment_status', 'pending')->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-danger bg-opacity-10 p-3 me-3">
                        <i class="fas fa-times-circle text-danger fs-4"></i>
                    </div>
                    <div>
                        <h6 class="mb-0">Failed Transaction</h6>
                        <h4 class="mb-0">{{ $appointments->where('payment.payment_status', 'failed')->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 rounded-start ps-4">
                                <div class="d-flex align-items-center">
                                    <span>Appointment Code</span>
                                    <i class="fas fa-sort ms-2 text-muted fs-6"></i>
                                </div>
                            </th>
                            <th class="border-0">
                                <div class="d-flex align-items-center">
                                    <span>Patient</span>
                                    <i class="fas fa-sort ms-2 text-muted fs-6"></i>
                                </div>
                            </th>
                            <th class="border-0">Diagnostic Test</th>
                            <th class="border-0">
                                <div class="d-flex align-items-center">
                                    <span>Scheduled Date</span>
                                    <i class="fas fa-sort ms-2 text-muted fs-6"></i>
                                </div>
                            </th>
                            <th class="border-0">Transaction ID</th>
                            <th class="border-0">Amount (₹) </th>
                            <th class="border-0">Payment Status</th>
                            <th class="border-0 rounded-end">Transaction Date</th>
                        </tr>
                    </thead>
                    <tbody id="appointmentTableBody">
                        @forelse ($appointments as $appointment)
                        <tr class="appointment-row">
                            <td class="ps-4 fw-semibold text-primary">{{ $appointment->appointment_id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="fw-medium text-dark">{{ $appointment->patient->name ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td>{{ $appointment->test->test_name ?? 'N/A' }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="far fa-calendar-alt me-2 text-muted"></i>
                                    <div class="fw-medium">
                                        {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}
                                    </div>
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('h:i A') }}
                                    </small>
                                </div>
                            </td>
                            <td>{{ $appointment->payment->Transaction_id ?? 'N/A' }}</td>
                            <td class="fw-medium">₹{{ $appointment->payment->amount ?? '0.00' }} <span
                                    class="text-muted small">INR</span></td>
                            <td>
                                <span
                                    class="badge rounded-pill 
                                    {{ $appointment->payment->payment_status === 'successful' ? 'bg-success-subtle text-success' : 
                                       ($appointment->payment->payment_status === 'pending' ? 'bg-warning-subtle text-warning' : 'bg-danger-subtle text-danger') }}">
                                    {{ ucfirst($appointment->payment->payment_status ?? 'N/A') }}
                                </span>
                            </td>
                            <td>
                                {{ $appointment->payment ?
                                \Carbon\Carbon::parse($appointment->payment->payment_date)->format('d M Y') : 'N/A' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="fas fa-folder-open text-muted mb-3 fs-2"></i>
                                    <p class="text-muted mb-0">No Payment Records Available</p>
                                    <p class="text-muted small mb-0">No billing transactions found for the selected criteria</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if(count($appointments) > 0)
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-muted">
            Showing <span class="fw-medium">{{ count($appointments) }}</span> records
        </div>
        <nav>
            <ul class="pagination">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    @endif
</div>

<style>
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

<script>
    const searchInput = document.getElementById('appointmentSearch');
    const rows = document.querySelectorAll('.appointment-row');

    searchInput.addEventListener('input', function () {
        const query = this.value.toLowerCase();

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>


@endsection