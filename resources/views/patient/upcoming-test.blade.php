@extends('patient.layout.app')

@section('title', 'Patient Dashboard')

@section('content')
<div class="container py-5">

    <!-- Title -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h4 class="fw-bold text-primary mb-0">
            <i class="fas fa-calendar-check me-2"></i>Upcoming Tests
        </h4>
    </div>

    <!-- Card -->
    <div class="card shadow-sm border-0">
        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr class="text-uppercase small text-muted">
                        <th>Appointment</th>
                        <th>Franchise</th>
                        <th>Location</th>
                        <th>Test</th>
                        <th>Transaction</th>
                        <th>Scheduled</th>
                        <th>Booked On</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pendingappointments as $appointment)
                    <tr>

                        <!-- Appointment ID -->
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $appointment->appointment_id }}
                            </span>
                        </td>

                        <!-- Franchise -->
                        <td class="fw-semibold">
                            {{ $appointment->franchise->lab_name ?? 'N/A' }}
                        </td>

                        <!-- Location -->
                        <td class="text-muted">
                            {{ $appointment->franchise->lab_location ?? 'N/A' }}
                        </td>

                        <!-- Test -->
                        <td>
                            <div>
                                <span class="badge bg-secondary">
                                    {{ $appointment->test_id }}
                                </span>
                            </div>
                            <div class="fw-semibold mt-1">
                                {{ $appointment->test->test_name ?? 'N/A' }}
                            </div>
                        </td>

                        <!-- Transaction -->
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $appointment->payment->Transaction_id ?? 'N/A' }}
                            </span>
                        </td>

                        <!-- Scheduled -->
                        <td>
                            <i class="far fa-calendar text-primary me-1"></i>
                            {{ $appointment->appointment_date }}
                        </td>

                        <!-- Created -->
                        <td class="text-muted small">
                            {{ $appointment->created_at }}
                        </td>

                        <!-- Actions -->
                        <td class="text-center">

                            <div class="d-flex flex-column gap-2">

                                <!-- Cancel -->
                                <form action="{{ route('patient.upcomingtest.delete', $appointment->appointment_id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                        <i class="fas fa-times me-1"></i> Cancel
                                    </button>
                                </form>

                                <!-- Reschedule -->
                                <button class="btn btn-sm btn-outline-primary w-100"
                                        data-bs-toggle="modal"
                                        data-bs-target="#rescheduleModal{{ $appointment->appointment_id }}">
                                    <i class="fas fa-edit me-1"></i> Reschedule
                                </button>

                            </div>

                        </td>
                    </tr>

                    <!-- Modal (Moved INSIDE loop → Fix bug) -->
                    <div class="modal fade"
                         id="rescheduleModal{{ $appointment->appointment_id }}"
                         tabindex="-1"
                         aria-hidden="true">

                        <div class="modal-dialog modal-dialog-centered">
                            <form method="POST"
                                  action="{{ route('appointment.reschedule', $appointment->appointment_id) }}">

                                @csrf
                                @method('PUT')

                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h6 class="modal-title">
                                            Reschedule Appointment
                                        </h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <label class="form-label">New Date & Time</label>
                                        <input type="datetime-local"
                                               name="appointment_date"
                                               class="form-control"
                                               required>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-success">
                                            Update
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary"
                                                data-bs-dismiss="modal">
                                            Cancel
                                        </button>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>

                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="far fa-calendar-times fs-1 d-block mb-3"></i>
                            <p class="mb-1 fw-semibold">No upcoming appointments</p>
                            <small>Your future bookings will appear here</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>
</div>

@endsection