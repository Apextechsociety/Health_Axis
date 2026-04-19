@extends('patient.layout.app')

@section('title', 'Test Comparison')

@section('content')

<div class="container py-4">

    <div class="accordion" id="categoryAccordion">

        @foreach($data as $category => $tests)

        <!-- CATEGORY -->
        <div class="accordion-item border-0 mb-4 shadow-sm rounded-4 overflow-hidden">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold text-primary bg-light"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#cat{{ Str::slug($category) }}">

                    <i class="fas fa-layer-group me-2"></i> {{ $category }}
                </button>
            </h2>

            <div id="cat{{ Str::slug($category) }}" class="accordion-collapse collapse">
                <div class="accordion-body bg-white">

                    <!-- TESTS -->
                    <div class="accordion" id="testAccordion{{ Str::slug($category) }}">

                        @foreach($tests as $testMaster)

                        <div class="accordion-item border-0 mb-3 rounded-3 shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#test{{ $testMaster->id }}">

                                    <i class="fas fa-vial me-2 text-secondary"></i>
                                    {{ $testMaster->test_name }}
                                </button>
                            </h2>

                            <div id="test{{ $testMaster->id }}" class="accordion-collapse collapse">
                                <div class="accordion-body">

                                    @php
                                        $sortedTests = $testMaster->test->sortBy('price');
                                        $minPrice = $sortedTests->min('price');
                                    @endphp

                                    <!-- LAB LIST -->
                                    @foreach($sortedTests as $test)

                                    <div class="card border-0 shadow-sm mb-3 lab-card">
                                        <div class="card-body d-flex justify-content-between align-items-center">

                                            <!-- LEFT -->
                                            <div>
                                                <h6 class="mb-1 fw-bold text-dark">
                                                    {{ $test->franchise->lab_name }}
                                                </h6>

                                                <small class="text-muted">
                                                    {{ $test->test_name }}
                                                </small>

                                                <div class="mt-2 d-flex gap-2 flex-wrap">
                                                    @if($test->home_collection)
                                                        <span class="badge bg-info text-dark">
                                                            <i class="fas fa-home me-1"></i> Home Collection
                                                        </span>
                                                    @endif

                                                    <span class="badge bg-light text-dark">
                                                        <i class="fas fa-check-circle text-success me-1"></i> Trusted Lab
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- RIGHT -->
                                            <div class="text-end">

                                                <h4 class="mb-1 fw-bold text-primary">
                                                    ₹{{ $test->price }}
                                                </h4>

                                                @if($test->price == $minPrice)
                                                    <span class="badge bg-success mb-2">
                                                        <i class="fas fa-star me-1"></i> Best Price
                                                    </span>
                                                @endif

                                                <div>
                                                    <a href="{{ route('pathlab.tests', $test->franchise->id) }}"
                                                       class="btn btn-sm btn-primary px-3">
                                                        Book Now
                                                    </a>
                                                </div>

                                            </div>

                                        </div>
                                    </div>

                                    @endforeach

                                </div>
                            </div>
                        </div>

                        @endforeach

                    </div>

                </div>
            </div>
        </div>

        @endforeach

    </div>

</div>


<style>
    /* Accordion Enhancements */
    .accordion-button {
        transition: all 0.2s ease;
    }

    .accordion-button:not(.collapsed) {
        background-color: rgba(67, 97, 238, 0.08);
        color: var(--primary);
    }

    .accordion-button:hover {
        background-color: rgba(67, 97, 238, 0.05);
    }

    /* Lab Card */
    .lab-card {
        border-radius: 12px;
        transition: all 0.25s ease;
    }

    .lab-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    /* Buttons */
    .btn-primary {
        border-radius: 8px;
    }

    /* Badge polish */
    .badge {
        font-size: 0.75rem;
        border-radius: 6px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .card-body {
            flex-direction: column;
            align-items: flex-start !important;
        }

        .text-end {
            width: 100%;
            margin-top: 10px;
            text-align: left !important;
        }
    }
</style>

@endsection