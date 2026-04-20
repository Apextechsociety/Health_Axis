@extends('admin.layout.app')

@section('title', 'Admin Dashboard')

@section('content')

<style>
    /* ===== PAGE TITLE ===== */
    h2 {
        font-weight: 600;
        color: #1F2937;
    }

    /* ===== CARD ===== */
    .card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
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

    /* Hover effect */
    .table-hover tbody tr:hover {
        background: #F5F9FF;
    }

    /* ===== PRICE STYLE ===== */
    td:last-child,
    td:nth-last-child(2) {
        font-weight: 500;
        color: #111827;
    }

    /* ===== BADGES FOR CATEGORY ===== */
    .test-category {
        background: #E0F2FE;
        color: #075985;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
    }

    /* ===== BUTTON ===== */
    .btn-outline-primary {
        border-radius: 8px;
        border-color: #2A7FFF;
        color: #2A7FFF;
    }

    .btn-outline-primary:hover {
        background: #2A7FFF;
        color: #ffffff;
    }

    /* ===== MODAL ===== */
    .modal-content {
        border-radius: 14px;
        border: none;
    }

    .modal-header {
        border-bottom: 1px solid #E5E7EB;
    }

    .modal-footer {
        border-top: 1px solid #E5E7EB;
    }

    /* ===== MODAL TEXT ===== */
    .modal-body p {
        margin-bottom: 8px;
        font-size: 14px;
    }
</style>

<div class="container py-5">
    <h2 class="mb-4">Diagnostic Test Management</h2>
    <p class="text-muted mb-3">Manage and monitor all laboratory tests across franchises</p>
    <div class="mb-3">
        <input type="text" class="form-control" placeholder="Search tests, categories, or centers...">
    </div>

    <div class="card shadow-sm p-3">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle text-nowrap">
                <thead class="table-light sticky-top">
                    <tr>
                        <th>Test ID</th>
                        <th>Diagnostic Center</th>
                        <th>Test Name</th>
                        <th>Test Category</th>
                        <th class="d-none d-md-table-cell">Description</th>
                        <th>Price (₹)</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tests as $test)
                    <tr>
                        <td>{{ $test->test_id }}</td>
                        <td>
                            <div><strong>ID:</strong> {{ $test->franchise_id }}</div>
                            <div class="small text-muted">{{ $test->franchise->lab_name ?? 'N/A' }}</div>
                        </td>
                        <td>{{ $test->test_name }}</td>
                        <td>
                            <span class="test-category">
                                {{ $test->testmaster->test_name }}
                            </span>
                        </td>
                        <td class="d-none d-md-table-cell">{{ Str::limit($test->test_description, 40) }}</td>
                        <td><strong>₹{{ $test->price }}</strong></td>
                        <td>
                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target="#testModal{{ $test->test_id }}">
                                <i class="fas fa-eye"></i> Details
                            </button>
                        </td>
                    </tr>

                    <!-- Modal -->
                    <div class="modal fade" id="testModal{{ $test->test_id }}" tabindex="-1"
                        aria-labelledby="testModalLabel{{ $test->test_id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="testModalLabel{{ $test->test_id }}">Test Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Test ID:</strong><br>{{ $test->test_id }}</p>
                                            <p><strong>Test Name:</strong><br>{{ $test->test_name }}</p>
                                            <p><strong>Category:</strong><br>{{ $test->testmaster->test_name }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Franchise ID:</strong><br>{{ $test->franchise_id }}</p>
                                            <p><strong>Center Name:</strong><br>{{ $test->franchise->lab_name ?? 'N/A'
                                                }}</p>
                                            <p><strong>Price:</strong><br>₹{{ $test->price }}</p>
                                        </div>
                                    </div>

                                    <hr>

                                    <p><strong>Description:</strong><br>{{ $test->test_description }}</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection