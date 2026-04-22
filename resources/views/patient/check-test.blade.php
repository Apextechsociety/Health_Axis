@extends('patient.layout.app')

@section('title', 'Patient Dashboard')

@section('content')



<div class="container py-5">
    <div class="page-header">
        <div>
            <div class="lab-info">
                <div class="lab-icon">
                    <i class="fas fa-flask"></i>
                </div>
                <h1 class="page-title">{{ $franchises->lab_name }}</h1>
            </div>
            <p class="text-muted mb-0">Browse and book available diagnostic tests</p>
        </div>
        <a href="{{ route('patient.Pathlab') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Back to Pathologies
        </a>
    </div>

    @if($tests->count())
    <div class="tests-container">
        @foreach($tests as $index => $test)
        <div class="test-card">
            <div class="test-number">{{ $index + 1 }}</div>
            <div class="test-info">
                <h3 class="test-name">{{ $test->test_name }}</h3>
                <p class="test-description">{{ $test->test_description }}</p>
            </div>
            <div class="test-price">
                <span class="price-label">Test Price</span>
                ₹{{ number_format($test->price, 2) }}
            </div>
            <div class="test-action">
                <button class="book-button" data-bs-toggle="modal" data-bs-target="#bookTestModal"
                    data-test-id="{{ $test->test_id }}" data-test-name="{{ $test->test_name }}"
                    data-test-price="{{ $test->price }}">
                    <i class="fas fa-calendar-check"></i> Book Now
                </button>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-state">
        <i class="fas fa-vial"></i>
        <p class="empty-state-text">No tests available</p>
        <span class="text-muted">This laboratory hasn't added any tests yet. Please check back later.</span>
    </div>
    @endif
</div>

<!-- Booking Modal -->
<div class="modal fade" id="bookTestModal" tabindex="-1" aria-labelledby="bookTestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="bookTestForm" method="POST" action="{{ route('book.test') }}" class="appointment-form">
            @csrf
            <input type="hidden" name="test_id" id="modalTestId">
            <input type="hidden" name="franchise_id" value="{{ $franchises->id }}">
            <input type="hidden" name="price" id="modalTestPrice">
            <input type="hidden" name="franchise_scanner" value="{{ $franchises->franchise_scanner }}">


            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-calendar-alt me-2"></i> Schedule Your Test</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="test-detail">
                        <div class="test-detail-row">
                            <span class="detail-label">Laboratory</span>
                            <span class="detail-value">{{ $franchises->lab_name }}</span>
                        </div>
                        <div class="test-detail-row">
                            <span class="detail-label">Test</span>
                            <span class="detail-value" id="modalTestName"></span>
                        </div>
                        <div class="test-detail-row">
                            <span class="detail-label">Price</span>
                            <span class="detail-value price-value">₹<span id="modalTestAmount"></span></span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="appointment_date"><i class="far fa-calendar me-2"></i>Select Appointment Date &
                            Time</label>
                        <input type="datetime-local" name="appointment_date" id="appointment_date" class="form-control"
                            required>
                        <small class="text-muted mt-2 d-block">Choose a convenient date and time for your test
                            appointment</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn submit-button">Confirm Booking</button>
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