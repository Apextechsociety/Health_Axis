@extends('patient.layout.app')

@section('title', 'Patient Dashboard')

@section('content')



<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <div class="d-flex align-items-center gap-3 mb-2">
                <div class="bg-primary text-white p-3 rounded-3 shadow-sm">
                    <i class="fas fa-flask"></i>
                </div>
                <h1 class="h3 fw-semibold mb-0">{{ $franchises->lab_name }}</h1>
            </div>
            <p class="text-muted mb-0">Browse and book available diagnostic tests</p>
        </div>

        <a href="{{ route('patient.Pathlab') }}" class="btn btn-light border rounded-pill px-3 shadow-sm">
            <i class="fas fa-arrow-left me-2"></i> Back
        </a>
    </div>

    @if($tests->count())
    <div class="d-flex flex-column gap-3">
        @foreach($tests as $index => $test)
        <div class="d-flex flex-wrap align-items-center justify-content-between bg-white p-4 rounded-4 shadow-sm border">
            
            <div class="bg-light text-primary fw-semibold px-3 py-2 rounded-3">
                {{ $index + 1 }}
            </div>

            <div class="flex-grow-1 ms-3">
                <h5 class="fw-semibold mb-1">{{ $test->test_name }}</h5>
                <p class="text-muted small mb-0">{{ $test->test_description }}</p>
            </div>

            <div class="text-end me-3">
                <small class="text-muted d-block">Test Price</small>
                <span class="fw-bold fs-5">₹{{ number_format($test->price, 2) }}</span>
            </div>

            <div>
                <button class="btn btn-primary rounded-pill px-4 shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#bookTestModal"
                    data-test-id="{{ $test->test_id }}"
                    data-test-name="{{ $test->test_name }}"
                    data-test-price="{{ $test->price }}">
                    <i class="fas fa-calendar-check me-1"></i> Book Now
                </button>
            </div>

        </div>
        @endforeach
    </div>
    @else
    <div class="text-center bg-white p-5 rounded-4 shadow-sm border">
        <i class="fas fa-vial fs-1 text-muted mb-3"></i>
        <p class="fw-medium mb-1">No tests available</p>
        <small class="text-muted">This laboratory hasn't added any tests yet. Please check back later.</small>
    </div>
    @endif
</div>

<!-- Booking Modal -->
<div class="modal fade" id="bookTestModal" tabindex="-1" aria-labelledby="bookTestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="bookTestForm" method="POST" action="{{ route('book.test') }}">
            @csrf
            <input type="hidden" name="test_id" id="modalTestId">
            <input type="hidden" name="franchise_id" value="{{ $franchises->id }}">
            <input type="hidden" name="price" id="modalTestPrice">
            <input type="hidden" name="franchise_scanner" value="{{ $franchises->franchise_scanner }}">

            <div class="modal-content rounded-4 shadow">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-semibold">
                        <i class="fas fa-calendar-alt me-2"></i> Schedule Your Test
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="bg-light p-3 rounded-3 mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Laboratory</span>
                            <span class="fw-medium">{{ $franchises->lab_name }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Test</span>
                            <span class="fw-medium" id="modalTestName"></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Price</span>
                            <span class="fw-semibold text-primary">₹<span id="modalTestAmount"></span></span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="appointment_date" class="form-label">
                            <i class="far fa-calendar me-2"></i>Select Appointment Date & Time
                        </label>
                        <input type="datetime-local" name="appointment_date" id="appointment_date"
                            class="form-control rounded-3" required>
                        <small class="text-muted">Choose a convenient date and time</small>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-3"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        Confirm Booking
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
      const bookTestModal = document.getElementById('bookTestModal');
      if (bookTestModal) {
        bookTestModal.addEventListener('show.bs.modal', function(event) {
          const button = event.relatedTarget;
          const testId = button.getAttribute('data-test-id');
          const testName = button.getAttribute('data-test-name');
          const testPrice = button.getAttribute('data-test-price');
          
          document.getElementById('modalTestId').value = testId;
          document.getElementById('modalTestPrice').value = testPrice;
          document.getElementById('modalTestName').textContent = testName;
          document.getElementById('modalTestAmount').textContent = parseFloat(testPrice).toFixed(2);
          
          // Set minimum date to today
          const dateInput = document.getElementById('appointment_date');
          if (dateInput) {
            const today = new Date();
            today.setMinutes(today.getMinutes() - today.getTimezoneOffset());
            const minDateTime = today.toISOString().slice(0,16);
            dateInput.min = minDateTime;
            
            // Set default value to tomorrow at noon
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            tomorrow.setHours(12, 0, 0, 0);
            tomorrow.setMinutes(tomorrow.getMinutes() - tomorrow.getTimezoneOffset());
            const defaultDateTime = tomorrow.toISOString().slice(0,16);
            dateInput.value = defaultDateTime;
          }
        });
      }
    });
</script>

@endsection