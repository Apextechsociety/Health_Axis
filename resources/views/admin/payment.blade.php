@extends('admin.layout.app')

@section('title', 'Transaction Management | Admin Dashboard')

@section('content')

<style>
    /* ===== CARD ===== */
    .card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
    }

    /* ===== PAGE TITLE ===== */
    h2 {
        font-weight: 600;
        color: #1F2937;
    }

    /* ===== STAT CARDS ===== */
    .border-start {
        border-left-width: 4px !important;
    }

    .card .text-xs {
        font-size: 12px;
        letter-spacing: 0.5px;
    }

    /* soften icon */
    .text-gray-300 {
        color: #D1D5DB !important;
    }

    /* ===== FILTER SECTION ===== */
    .card-body.bg-light {
        background: #F9FAFB !important;
    }

    /* ===== INPUTS ===== */
    .form-control,
    .form-select {
        border-radius: 10px;
        border: 1px solid #E5E7EB;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #2A7FFF;
        box-shadow: 0 0 0 3px rgba(42, 127, 255, 0.1);
    }

    /* ===== TABLE ===== */
    .table {
        font-size: 14px;
    }

    .table thead {
        background: #F9FAFB;
    }

    .table th {
        font-weight: 600;
        color: #374151;
        border-bottom: 1px solid #E5E7EB;
    }

    .table td {
        border-top: 1px solid #F1F5F9;
    }

    .table-hover tbody tr:hover {
        background: #F5F9FF;
    }

    /* ===== STATUS BADGES ===== */
    .badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 500;
    }

    /* healthcare color tones */
    .bg-success {
        background: #DCFCE7 !important;
        color: #166534 !important;
    }

    .bg-warning {
        background: #FEF3C7 !important;
        color: #92400E !important;
    }

    .bg-danger {
        background: #FEE2E2 !important;
        color: #991B1B !important;
    }

    /* ===== BUTTON ===== */
    .btn-primary {
        background: #2A7FFF;
        border: none;
        border-radius: 10px;
    }

    .btn-outline-secondary {
        border-radius: 10px;
    }

    /* ===== EMPTY STATE ===== */
    .fa-search-dollar {
        opacity: 0.6;
    }
</style>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Billing & Transactions</h2>
        <p class="text-muted mb-0">Track payments, revenue, and billing activity across all diagnostic centers</p>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-5 border-success shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Collected Revenue</div>
                            <div class="h5 mb-0 fw-bold">₹{{ number_format($totalRevenue ?? 0, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-5 border-primary shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Completed Payments</div>
                            <div class="h5 mb-0 fw-bold">{{ $successfulTransactions ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-5 border-warning shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">Pending Payments</div>
                            <div class="h5 mb-0 fw-bold">{{ $pendingTransactions ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-5 border-danger shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-danger text-uppercase mb-1">Failed Payments</div>
                            <div class="h5 mb-0 fw-bold">{{ $failedTransactions
                                ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-filter me-1 text-primary"></i>
                    Advanced Billing Filters
                </h5>
                <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse"
                    data-bs-target="#filterCollapse">
                    <i class="fas fa-sliders-h me-1"></i> Filters
                </button>
            </div>
        </div>

        <div class="collapse show" id="filterCollapse">
            <div class="card-body bg-light">
                <form method="GET" action="{{ route('admin.payment') }}" class="row g-3">
                    <div class="col-md-3">
                        <label for="statusFilter" class="form-label">Payment Status</label>
                        <select class="form-select" id="statusFilter" name="status">
                            <option value="">All Statuses</option>
                            <option value="successful">Successful</option>
                            <option value="pending">Pending</option>
                            <option value="failed">Failed</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="dateRangeFilter" class="form-label">Date Range</label>
                        <div class="input-group">
                            <input type="date" class="form-control" id="startDate" name="start_date">
                            <span class="input-group-text">to</span>
                            <input type="date" class="form-control" id="endDate" name="end_date">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="amountFilter" class="form-label">Amount Range</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" class="form-control" id="minAmount" placeholder="Min"
                                name="min_amount">
                            <span class="input-group-text">-</span>
                            <input type="number" class="form-control" id="maxAmount" placeholder="Max"
                                name="max_amount">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Pathology Name</label>
                        <input type="text" class="form-control" id="pathologyFilter" placeholder="Enter lab name"
                            name="pathology">
                    </div>

                    <div class="col-md-3">
                        <label for="searchFilter" class="form-label">Search</label>
                        <input type="text" class="form-control" id="searchFilter"
                            placeholder="Search by Transaction ID..." name="search">
                    </div>

                    <div class="col-12">
                        <div class="d-flex gap-2">
                            <button type="submit" id="applyFilters" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i> Apply Filters
                            </button>
                            <button type="reset" id="resetFilters" class="btn btn-outline-secondary">
                                <i class="fas fa-undo me-1"></i> Reset
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-money-bill-wave me-1 text-primary"></i>
                Transactions List
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0" id="transactionsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Payment ID</th>
                            <th>Pathology Name</th>
                            <th>Transaction ID</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                        <tr data-status="{{ $payment->payment_status }}" data-amount="{{ $payment->amount }}"
                            data-date="{{ \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d') }}"
                            data-id="{{ strtolower($payment->Transaction_id) }}">

                            <td>
                                <span class="fw-medium">{{ $payment->payment_id }}</span>
                            </td>
                            <td>
                                <div>
                                    <span class="fw-medium">{{ $payment->appointment?->franchise?->lab_name ?? 'N/A'
                                        }}</span>
                                    <small class="text-muted d-block">Diagnostic Center</small>
                                </div>
                            </td>
                            <td>
                                <span class="fw-medium text-primary">{{ $payment->Transaction_id }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-success">
                                    ₹{{ number_format($payment->amount, 2) }}
                                </div>
                            </td>
                            <td>
                                @php
                                $statusClass = [
                                'successful' => 'bg-success',
                                'pending' => 'bg-warning text-dark',
                                'failed' => 'bg-danger',
                                ];
                                $badgeClass = $statusClass[$payment->payment_status] ?? 'bg-secondary';
                                @endphp
                                <span class="badge {{ $badgeClass }} px-3 py-2">
                                    {{ ucfirst($payment->payment_status) }}
                                </span>
                            </td>
                            <td>
                                <div>{{ \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') }}</div>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($payment->payment_date)->format('h:i
                                    A') }}</small>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="fas fa-search-dollar fa-3x text-muted mb-3"></i>
                                    <h5>No Transactions Found</h5>
                                    <p class="text-muted">There are no transactions matching your criteria</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection