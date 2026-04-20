@extends('admin.layout.app')

@section('title', 'Query Management - Pathlab Admin')

@section('content')

<style>
    /* ===== CARD ===== */
    .card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
    }

    /* ===== HEADER ===== */
    .card-header h5 {
        font-weight: 600;
        color: #1F2937;
    }

    /* ===== SEARCH ===== */
    #querySearch {
        border-radius: 10px;
        border: 1px solid #E5E7EB;
    }

    #querySearch:focus {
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
        font-size: 11px;
        letter-spacing: 0.5px;
        color: #6B7280;
        border-bottom: 1px solid #E5E7EB;
    }

    .table td {
        border-top: 1px solid #F1F5F9;
    }

    /* Hover */
    .table-hover tbody tr:hover {
        background: #F5F9FF;
    }

    /* ===== BADGE ===== */
    .badge.bg-secondary {
        background: #EEF2FF !important;
        color: #3730A3 !important;
        font-weight: 500;
    }

    /* ===== MESSAGE BOX ===== */
    .text-wrap {
        color: #374151;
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

    /* ===== EMPTY STATE ===== */
    .fa-inbox {
        opacity: 0.6;
    }
</style>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold text-primary">
                        <i class="fas fa-headset me-2"></i>Patient Queries & Support
                    </h5>
                    <p class="text-muted mb-0 small">Review and respond to patient inquiries and support requests</p>
                    <div>
                        <input type="text" id="querySearch" class="form-control form-control-sm"
                            placeholder="Search by name, email or message...">
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table table-hover align-middle mb-0" id="queriesTable">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Person Details</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Contact</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Message</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($query as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex px-3">
                                            <div class="my-auto">
                                                <span class="badge bg-secondary">#{{ $item->id }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex px-3 py-1 align-items-center">
                                            <div class="me-3">
                                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center"
                                                    style="width:40px;height:40px;">
                                                    <i class="fas fa-user text-secondary"></i>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">{{ $item->name }}</h6>
                                                <p class="text-xs text-muted mb-0">Received: {{
                                                    $item->created_at->format('M d, Y') }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column px-3">
                                            <p class="text-xs mb-0"><i class="fas fa-envelope me-1"></i> {{ $item->email
                                                }}</p>
                                            <p class="text-xs mb-0"><i class="fas fa-phone me-1"></i> {{
                                                $item->phone_number }}</p>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="px-3">
                                            <p class="text-xs mb-0 text-wrap bg-light p-2 rounded"
                                                style="max-width: 280px;">
                                                {{ Str::limit($item->message, 100) }}
                                                @if(strlen($item->message) > 100)
                                                <a href="#" data-bs-toggle="modal"
                                                    data-bs-target="#messageModal{{ $item->id }}"
                                                    class="text-primary">Read more</a>
                                                @endif
                                            </p>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Full Message Modal -->
                                <div class="modal fade" id="messageModal{{ $item->id }}" tabindex="-1"
                                    aria-labelledby="messageModalLabel{{ $item->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="messageModalLabel{{ $item->id }}">Query from
                                                    {{ $item->name }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="mb-2"><strong>Date:</strong> {{ $item->created_at->format('F
                                                    d, Y h:i A') }}</p>
                                                <p class="mb-2"><strong>Email:</strong> {{ $item->email }}</p>
                                                <p class="mb-2"><strong>Phone:</strong> {{ $item->phone_number }}</p>
                                                <div class="card border-0 bg-light p-3 mt-3">
                                                    <p class="mb-0">{{ $item->message }}</p>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-sm btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <p class="mb-0">No queries found</p>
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
    </div>
</div>

@push('scripts')
<script>
    // Search functionality
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('querySearch');
        
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const table = document.getElementById('queriesTable');
            const rows = table.getElementsByTagName('tr');
            
            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                if (!row.querySelector('td')) continue;
                
                const cells = row.getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < cells.length; j++) {
                    const cellText = cells[j].textContent.toLowerCase();
                    if (cellText.indexOf(searchTerm) > -1) {
                        found = true;
                        break;
                    }
                }
                
                row.style.display = found ? '' : 'none';
            }
        });
    });
</script>
@endpush
@endsection