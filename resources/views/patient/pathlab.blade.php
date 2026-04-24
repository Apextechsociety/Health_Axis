@extends('patient.layout.app')

@section('title', 'Patient Dashboard')

@section('content')

<style>
    :root {
        --primary-color: #4056A1;
        --secondary-color: #3CAEA3;
        --light-bg: #f4f7fb;
        --card-border-radius: 14px;
    }

    body {
        background: var(--light-bg);
    }

    /* Header */
    .page-header {
        background: transparent;
        text-align: center;
        margin-bottom: 30px;
    }

    .page-title {
        font-weight: 700;
        font-size: 2rem;
        color: #222;
    }

    .page-subtitle {
        color: #6c757d;
        font-size: 0.95rem;
    }

    /* Search */
    .search-input {
        border-radius: 30px;
        height: 48px;
        padding-left: 18px;
        border: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .input-group .btn {
        border-radius: 30px;
        margin-left: 8px;
        padding: 0 18px;
    }

    /* GRID IMPROVEMENT */
    .row {
        row-gap: 20px;
    }

    /* Card */
    .lab-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        transition: 0.25s;
        overflow: hidden;
        height: 100%;
    }

    .lab-card:hover {
        transform: translateY(-5px);
    }

    /* Image */
    .lab-image-container {
        height: 160px;
    }

    .lab-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Content */
    .lab-card-content {
        padding: 16px;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .lab-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .lab-name {
        font-size: 1.05rem;
        font-weight: 600;
        color: #222;
    }

    /* Badges */
    .lab-badges {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }

    .lab-badge {
        font-size: 0.7rem;
        padding: 4px 10px;
        border-radius: 20px;
    }

    /* Info */
    .lab-info-list {
        font-size: 0.85rem;
        color: #555;
        margin-bottom: 15px;
        flex-grow: 1;
    }

    .lab-info-item {
        margin-bottom: 6px;
    }

    /* BUTTON (MAJOR CHANGE) */
    .btn-view-tests {
        border-radius: 30px;
        font-size: 0.95rem;
        padding: 12px;
        font-weight: 600;
        background: linear-gradient(135deg, #3CAEA3, #4056A1);
        border: none;
        color: #fff;
        transition: 0.25s;
    }

    .btn-view-tests:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }

    /* Empty */
    .empty-state {
        text-align: center;
        padding: 50px;
    }
</style>

<div class="container my-5">

    <div class="page-header">
        <h1 class="page-title">Find a Lab Near You</h1>
        <p class="page-subtitle">Search and book tests easily</p>
    </div>

    <div class="row">
        <div class="col-lg-8 col-md-10 mx-auto">
            <div class="search-container mb-4">
                <div class="input-group">
                    <input type="text" class="form-control search-input"
                        placeholder="Search lab, city or location..." id="searchInput">
                    <button class="btn btn-primary">Search</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        @forelse($franchises as $franchise)
        <div class="col-lg-4 col-md-6 franchise-card"
            data-name="{{ strtolower($franchise->lab_name) }}"
            data-location="{{ strtolower($franchise->lab_location) }}"
            data-city="{{ strtolower($franchise->city) }}"
            data-pincode="{{ $franchise->pincode }}">

            <div class="lab-card">

                <div class="lab-image-container">
                    <img src="{{ asset('storage/' . $franchise->franchise_image) }}"
                        class="lab-image"
                        alt="{{ $franchise->lab_name }}">
                </div>

                <div class="lab-card-content">

                    <div class="lab-header">
                        <h5 class="lab-name">{{ $franchise->lab_name }}</h5>
                        <span class="badge bg-light text-dark">{{ $franchise->test_count }}+</span>
                    </div>

                    <div class="lab-badges">
                        @if($franchise->home_collection)
                        <span class="lab-badge bg-success text-white">Home</span>
                        @endif
                        @if($franchise->insurance_accepted)
                        <span class="lab-badge bg-info text-white">Insurance</span>
                        @endif
                    </div>

                    <div class="lab-info-list">
                        <div class="lab-info-item">
                            <i class="fas fa-map-marker-alt text-primary me-1"></i>
                            {{ $franchise->lab_location }}, {{ $franchise->city }} - {{ $franchise->pincode }}
                        </div>
                        <div class="lab-info-item">
                            <i class="fas fa-phone-alt text-primary me-1"></i>
                            {{ $franchise->contact }}
                        </div>
                        <div class="lab-info-item">
                            <i class="fas fa-clock text-primary me-1"></i>
                            {{ $franchise->Ohours }}
                        </div>
                    </div>

                    <!-- BUTTON NOW FEELS LIKE FOOTER CTA -->
                    <a href="{{ route('pathlab.tests', $franchise->id) }}"
                        class="btn btn-view-tests w-100">
                        <i class="fas fa-flask me-2"></i> View Tests
                    </a>

                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="empty-state">
                <p>No labs found</p>
            </div>
        </div>
        @endforelse
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function () {
        const query = this.value.toLowerCase();
        const cards = document.querySelectorAll('.franchise-card');
        
        cards.forEach(card => {
            const name = card.getAttribute('data-name');
            const location = card.getAttribute('data-location');
            const city = card.getAttribute('data-city');
            const pincode = card.getAttribute('data-pincode');
            
            if (name.includes(query) || location.includes(query) || city.includes(query) || pincode.includes(query)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>

@endsection