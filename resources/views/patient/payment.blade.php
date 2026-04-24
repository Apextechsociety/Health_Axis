@extends('patient.layout.app')

@section('title', 'Patient Dashboard - Transaction History')

@section('content')

<style>
    body {
        background: #f5f7fb;
    }

    .card {
        border-radius: 14px;
    }

    .table th {
        font-size: 0.85rem;
        text-transform: uppercase;
        color: #6c757d;
        letter-spacing: 0.5px;
    }

    .table td {
        font-size: 0.9rem;
        vertical-align: middle;
    }

    .transaction-row {
        transition: 0.2s;
    }

    .transaction-row:hover {
        background-color: #f8f9ff;
    }

    .badge {
        font-size: 0.75rem;
        font-weight: 500;
    }

    .btn-outline-primary {
        border-radius: 20px;
        padding: 5px 14px;
        font-size: 0.85rem;
    }

    .modal-content {
        border-radius: 14px;
    }

    .modal-header {
        border-bottom: none;
    }

    .modal-footer {
        border-top: none;
    }

    .form-control {
        border-radius: 25px;
    }

    .input-group .btn {
        border-radius: 25px;
    }
</style>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="fw-bold text-primary">Transaction History</h2>
            <p class="text-muted">View and track all your payment records</p>
        </div>
        <div class="col-md-4 d-flex justify-content-md-end align-items-center">
            <div class="input-group shadow-sm">
                <input type="text" class="form-control" placeholder="Search transactions..." id="txnSearchInput">
                <button class="btn btn-primary" type="button">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="card-header bg-white py-3 border-bottom">
            <div class="row align-items-center">
                <div class="col">
                    <span class="fw-semibold text-dark">Your Payment Records</span>
                </div>
                <div class="col-auto">
                    <select class="form-select form-select-sm rounded-pill" id="statusFilter">
                        <option value="all">All Statuses</option>
                        <option value="successful">Successful</option>
                        <option value="pending">Pending</option>
                        <option value="failed">Failed</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            @if($transactions->count())
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle" id="transactionsTable">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3">Transaction ID</th>
                            <th class="px-4 py-3">Amount</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Date & Time</th>
                            <th class="px-4 py-3 text-center">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $txn)
                        <tr class="transaction-row" data-status="{{ $txn->payment_status }}">
                            <td class="px-4 py-3">
                                <span class="fw-semibold">{{ $txn->Transaction_id }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="fw-semibold text-dark">₹{{ number_format($txn->amount, 2) }}</span>
                            </td>
                            <td class="px-4 py-3">
                                @if($txn->payment_status === 'successful')
                                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                                        <i class="fas fa-check-circle me-1"></i> Successful
                                    </span>
                                @elseif($txn->payment_status === 'pending')
                                    <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill">
                                        <i class="fas fa-clock me-1"></i> Pending
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill">
                                        <i class="fas fa-times-circle me-1"></i> Failed
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div>
                                    <div class="fw-medium text-dark">
                                        {{ \Carbon\Carbon::parse($txn->payment_date)->format('d M Y') }}
                                    </div>
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($txn->payment_date)->format('h:i A') }}
                                    </small>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#txnDetails{{ $txn->payment_id }}">
                                    View
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-receipt text-muted opacity-25" style="font-size: 3rem;"></i>
                <h5 class="mt-3 mb-2">No Transactions Found</h5>
                <p class="text-muted mb-4">You haven't made any payments yet.</p>
                <a href="{{ route('patient.tests') }}" class="btn btn-primary px-4 py-2 rounded-pill">
                    Book Your First Test
                </a>
            </div>
            @endif
        </div>
        
        @if($transactions->count() > 0 && method_exists($transactions, 'links'))
        <div class="card-footer bg-white py-3">
            {{ $transactions->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Transaction Details Modal -->
@foreach($transactions as $txn)
<div class="modal fade" id="txnDetails{{ $txn->payment_id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-semibold">Transaction Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <small class="text-muted">Payment ID</small>
                        <div class="fw-semibold">{{ $txn->payment_id }}</div>
                    </div>
                    <div>
                        @if($txn->payment_status === 'successful')
                            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                                Successful
                            </span>
                        @elseif($txn->payment_status === 'pending')
                            <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill">
                                Pending
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill">
                                Failed
                            </span>
                        @endif
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-6">
                        <small class="text-muted">Amount</small>
                        <div class="fw-semibold">₹{{ number_format($txn->amount, 2) }}</div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Date & Time</small>
                        <div>{{ \Carbon\Carbon::parse($txn->payment_date)->format('d M Y, h:i A') }}</div>
                    </div>

                    <div class="col-12">
                        <hr>
                    </div>

                    <div class="col-6">
                        <small class="text-muted">Payment Method</small>
                        <div>{{ $txn->payment_method ?? 'Online' }}</div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const txnSearchInput = document.getElementById('txnSearchInput');
    if (txnSearchInput) {
        txnSearchInput.addEventListener('keyup', filterTransactions);
    }
    
    // Status filter functionality
    const statusFilter = document.getElementById('statusFilter');
    if (statusFilter) {
        statusFilter.addEventListener('change', filterTransactions);
    }
    
    function filterTransactions() {
        const searchValue = txnSearchInput.value.toLowerCase();
        const statusValue = statusFilter.value;
        
        const rows = document.querySelectorAll('.transaction-row');
        
        rows.forEach(row => {
            const rowData = row.textContent.toLowerCase();
            const rowStatus = row.getAttribute('data-status');
            
            const matchesSearch = rowData.includes(searchValue);
            const matchesStatus = statusValue === 'all' || rowStatus === statusValue;
            
            if (matchesSearch && matchesStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
});
</script>
@endsection