@extends('patient.layout.app')

@section('title', 'Patient Dashboard')

@section('content')
{{-- Patient Dashboard - Redesigned UI --}}

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&family=Playfair+Display:wght@500;600&display=swap');

    :root {
        --teal: #0d7377;
        --teal-light: #14a085;
        --teal-muted: #e6f4f4;
        --navy: #0f2744;
        --navy-mid: #1e3a5f;
        --gold: #e8a838;
        --danger: #e5534b;
        --success: #27a96c;
        --bg: #f4f7f9;
        --surface: #ffffff;
        --border: #e2e8ed;
        --text-primary: #0f2744;
        --text-secondary: #5b6e82;
        --text-muted: #98a8b6;
        --shadow-sm: 0 2px 8px rgba(15, 39, 68, .07);
        --shadow-md: 0 6px 24px rgba(15, 39, 68, .10);
        --shadow-lg: 0 16px 48px rgba(15, 39, 68, .13);
        --radius: 16px;
        --radius-sm: 10px;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--bg);
        color: var(--text-primary);
        -webkit-font-smoothing: antialiased;
    }

    /* ── Layout ── */
    .dash-wrap {
        max-width: 1280px;
        margin: 0 auto;
        padding: 32px 24px 60px;
    }

    /* ── Top Header Bar ── */
    .dash-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 32px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .dash-greeting {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .dash-avatar {
        width: 52px;
        height: 52px;
        background: linear-gradient(135deg, var(--teal), var(--navy-mid));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-family: 'Playfair Display', serif;
        font-size: 20px;
        font-weight: 600;
        flex-shrink: 0;
        box-shadow: 0 4px 14px rgba(13, 115, 119, .35);
    }

    .dash-greeting-text .label {
        font-size: 12px;
        font-weight: 500;
        color: var(--text-muted);
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .dash-greeting-text h1 {
        font-family: 'Playfair Display', serif;
        font-size: 22px;
        font-weight: 600;
        color: var(--navy);
        line-height: 1.2;
    }

    .btn-primary-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 22px;
        background: linear-gradient(135deg, var(--teal), var(--teal-light));
        color: #fff;
        border: none;
        border-radius: 50px;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        box-shadow: 0 4px 16px rgba(13, 115, 119, .30);
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .btn-primary-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(13, 115, 119, .38);
        color: #fff;
        text-decoration: none;
    }

    /* ── Stats Row ── */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 28px;
    }

    @media (max-width: 900px) {
        .stats-row {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 600px) {
        .stats-row {
            grid-template-columns: 1fr;
        }

        .dash-topbar {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    /* ── Card ── */
    .card {
        background: var(--surface);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
        overflow: hidden;
        transition: box-shadow .2s ease;
    }

    .card:hover {
        box-shadow: var(--shadow-md);
    }

    /* ── Profile Card ── */
    .profile-card {
        border-top: 4px solid var(--teal);
    }

    .profile-card-header {
        padding: 18px 20px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid var(--border);
    }

    .profile-card-header h6 {
        font-size: 13px;
        font-weight: 600;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: var(--text-muted);
        margin: 0;
    }

    .profile-card-header a {
        width: 30px;
        height: 30px;
        background: var(--teal-muted);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--teal);
        text-decoration: none;
        font-size: 13px;
        transition: background .15s;
    }

    .profile-card-header a:hover {
        background: var(--teal);
        color: #fff;
    }

    .profile-card-body {
        padding: 16px 20px;
    }

    .profile-row {
        display: flex;
        align-items: baseline;
        gap: 8px;
        padding: 7px 0;
        border-bottom: 1px solid #f0f4f7;
    }

    .profile-row:last-child {
        border-bottom: none;
    }

    .profile-key {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: .05em;
        min-width: 90px;
        flex-shrink: 0;
    }

    .profile-val {
        font-size: 13.5px;
        font-weight: 500;
        color: var(--text-primary);
    }

    .profile-id-badge {
        display: inline-flex;
        align-items: center;
        background: var(--teal-muted);
        color: var(--teal);
        font-size: 12px;
        font-weight: 700;
        padding: 2px 10px;
        border-radius: 20px;
        letter-spacing: .04em;
    }

    /* ── Billing / Labs Stat Cards ── */
    .stat-card {
        padding: 24px 20px;
    }

    .stat-card-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-bottom: 16px;
    }

    .icon-teal {
        background: var(--teal-muted);
        color: var(--teal);
    }

    .icon-gold {
        background: #fdf3e0;
        color: var(--gold);
    }

    .icon-navy {
        background: #eef1f8;
        color: var(--navy-mid);
    }

    .stat-card-title {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: var(--text-muted);
        margin-bottom: 18px;
    }

    .billing-split {
        display: flex;
        gap: 16px;
        margin-bottom: 20px;
    }

    .billing-item {
        flex: 1;
    }

    .billing-amount {
        font-family: 'Playfair Display', serif;
        font-size: 24px;
        font-weight: 600;
        color: var(--text-primary);
        line-height: 1;
        margin-bottom: 4px;
    }

    .billing-amount.danger {
        color: var(--danger);
    }

    .billing-label {
        font-size: 11px;
        font-weight: 500;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .billing-divider {
        width: 1px;
        background: var(--border);
        align-self: stretch;
    }

    .labs-count {
        font-family: 'Playfair Display', serif;
        font-size: 42px;
        font-weight: 600;
        color: var(--navy);
        line-height: 1;
        margin-bottom: 4px;
    }

    .labs-sublabel {
        font-size: 12px;
        color: var(--text-muted);
        font-weight: 400;
        margin-bottom: 20px;
    }

    .btn-outline-teal {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 18px;
        border: 1.5px solid var(--teal);
        color: var(--teal);
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        background: transparent;
        cursor: pointer;
        transition: all .18s ease;
        width: 100%;
        justify-content: center;
    }

    .btn-outline-teal:hover {
        background: var(--teal);
        color: #fff;
        text-decoration: none;
    }

    .btn-text-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
        color: var(--teal);
        text-decoration: none;
        padding: 8px 0;
        transition: gap .15s;
    }

    .btn-text-link:hover {
        gap: 10px;
        color: var(--teal);
        text-decoration: none;
    }

    /* ── Section Cards (Tables) ── */
    .section-card {
        margin-bottom: 24px;
    }

    .section-card-header {
        padding: 18px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid var(--border);
    }

    .section-card-header-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .section-card-header h5 {
        font-size: 15px;
        font-weight: 600;
        color: var(--navy);
        margin: 0;
    }

    .btn-view-all {
        font-size: 12px;
        font-weight: 600;
        color: var(--teal);
        text-decoration: none;
        padding: 6px 14px;
        border: 1.5px solid var(--teal-muted);
        border-radius: 20px;
        background: var(--teal-muted);
        transition: all .15s;
    }

    .btn-view-all:hover {
        background: var(--teal);
        border-color: var(--teal);
        color: #fff;
        text-decoration: none;
    }

    /* ── Table ── */
    .dash-table {
        width: 100%;
        border-collapse: collapse;
    }

    .dash-table thead th {
        padding: 12px 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: var(--text-muted);
        background: #f8fafb;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }

    .dash-table tbody tr {
        border-bottom: 1px solid #f0f4f7;
        transition: background .15s;
    }

    .dash-table tbody tr:last-child {
        border-bottom: none;
    }

    .dash-table tbody tr:hover {
        background: #f8fafb;
    }

    .dash-table tbody td {
        padding: 14px 20px;
        font-size: 13.5px;
        color: var(--text-primary);
        vertical-align: middle;
    }

    .appt-id {
        font-weight: 700;
        font-size: 12px;
        color: var(--teal);
        background: var(--teal-muted);
        padding: 3px 10px;
        border-radius: 20px;
        display: inline-block;
        letter-spacing: .04em;
    }

    .appt-date {
        font-weight: 600;
        color: var(--navy);
        font-size: 13px;
    }

    .lab-name {
        font-weight: 600;
        color: var(--navy);
        font-size: 13px;
    }

    .lab-sub {
        font-size: 11.5px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .test-name-pill {
        display: inline-block;
        background: #eef1f8;
        color: var(--navy-mid);
        font-size: 12px;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 20px;
    }

    /* ── Status Badges ── */
    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 20px;
        text-transform: capitalize;
    }

    .badge-status::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        opacity: .7;
    }

    .badge-confirmed {
        background: #d4f5e9;
        color: var(--success);
    }

    .badge-pending {
        background: #fdf3e0;
        color: #c87f0a;
    }

    .badge-cancelled {
        background: #fde8e7;
        color: var(--danger);
    }

    /* ── Action Buttons ── */
    .action-group {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .btn-cancel-sm {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        background: #fde8e7;
        color: var(--danger);
        border: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: background .15s;
    }

    .btn-cancel-sm:hover {
        background: var(--danger);
        color: #fff;
    }

    .btn-reschedule-sm {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        background: #eef1f8;
        color: var(--navy-mid);
        border: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s;
    }

    .btn-reschedule-sm:hover {
        background: var(--navy-mid);
        color: #fff;
    }

    /* ── Empty State ── */
    .empty-state {
        padding: 48px 24px;
        text-align: center;
    }

    .empty-state-icon {
        width: 60px;
        height: 60px;
        background: var(--teal-muted);
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: var(--teal);
        margin: 0 auto 16px;
    }

    .empty-state h6 {
        font-size: 15px;
        font-weight: 600;
        color: var(--navy);
        margin-bottom: 6px;
    }

    .empty-state p {
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 20px;
    }

    /* ── Modal ── */
    .modal-content {
        border-radius: var(--radius);
        border: none;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
    }

    .modal-header {
        background: linear-gradient(135deg, var(--navy), var(--navy-mid));
        padding: 20px 24px;
        border-bottom: none;
    }

    .modal-title {
        color: #fff;
        font-family: 'Playfair Display', serif;
        font-size: 17px;
        font-weight: 600;
    }

    .modal-header .btn-close {
        filter: invert(1) brightness(2);
    }

    .modal-body {
        padding: 28px 24px 10px;
    }

    .modal-footer {
        padding: 10px 24px 24px;
        border-top: none;
        gap: 10px;
    }

    .form-label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: var(--text-secondary);
        margin-bottom: 8px;
    }

    .form-control {
        border-radius: 10px;
        border: 1.5px solid var(--border);
        padding: 10px 14px;
        font-size: 14px;
        color: var(--text-primary);
        transition: border-color .15s, box-shadow .15s;
    }

    .form-control:focus {
        border-color: var(--teal);
        box-shadow: 0 0 0 3px rgba(13, 115, 119, .12);
        outline: none;
    }

    .btn-modal-confirm {
        padding: 10px 24px;
        background: linear-gradient(135deg, var(--teal), var(--teal-light));
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: opacity .15s;
    }

    .btn-modal-confirm:hover {
        opacity: .88;
    }

    .btn-modal-cancel {
        padding: 10px 20px;
        background: #f0f4f7;
        color: var(--text-secondary);
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s;
    }

    .btn-modal-cancel:hover {
        background: var(--border);
    }

    /* ── Responsive table ── */
    .table-responsive {
        overflow-x: auto;
    }

    /* ── Fade-in animation ── */
    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(16px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .anim-1 {
        animation: fadeUp .4s ease both;
    }

    .anim-2 {
        animation: fadeUp .4s .08s ease both;
    }

    .anim-3 {
        animation: fadeUp .4s .16s ease both;
    }

    .anim-4 {
        animation: fadeUp .4s .24s ease both;
    }

    .anim-5 {
        animation: fadeUp .4s .32s ease both;
    }
</style>


<div class="dash-wrap">

    {{-- ── Top Header ── --}}
    <div class="dash-topbar anim-1">
        <div class="dash-greeting">
            <div class="dash-avatar">{{ strtoupper(substr($profile['name'], 0, 1)) }}</div>
            <div class="dash-greeting-text">
                <div class="label">Patient Dashboard</div>
                <h1>Welcome back, {{ $profile['name'] }}</h1>
            </div>
        </div>
        <a href="{{ route('patient.Pathlab') }}" class="btn-primary-action">
            <i class="fas fa-plus-circle"></i> Book New Test
        </a>
    </div>

    {{-- ── Stats Row ── --}}
    <div class="stats-row anim-2">

        {{-- Profile Card --}}
        <div class="card profile-card">
            <div class="profile-card-header">
                <h6>Personal Profile</h6>
                <a href="{{ route('patient.profile') }}" title="Edit Profile"><i class="fas fa-pen"></i></a>
            </div>
            <div class="profile-card-body">
                <div class="profile-row">
                    <span class="profile-key">Patient ID</span>
                    <span class="profile-id-badge">{{ $profile['id'] }}</span>
                </div>
                <div class="profile-row">
                    <span class="profile-key">Full Name</span>
                    <span class="profile-val">{{ $profile['name'] }}</span>
                </div>
                <div class="profile-row">
                    <span class="profile-key">Age</span>
                    <span class="profile-val">{{ $profile['age'] }} yrs</span>
                </div>
                <div class="profile-row">
                    <span class="profile-key">Date of Birth</span>
                    <span class="profile-val">{{ $profile['dob'] }}</span>
                </div>
                <div class="profile-row">
                    <span class="profile-key">Gender</span>
                    <span class="profile-val">{{ $profile['gender'] }}</span>
                </div>
                <div class="profile-row">
                    <span class="profile-key">Contact</span>
                    <span class="profile-val">{{ $profile['contact'] }}</span>
                </div>
                <div class="profile-row">
                    <span class="profile-key">Address</span>
                    <span class="profile-val">{{ $profile['address'] }}, {{ $profile['city'] }}</span>
                </div>
            </div>
        </div>

        {{-- Billing Card --}}
        <div class="card">
            <div class="stat-card">
                <div class="stat-card-icon icon-gold"><i class="fas fa-file-invoice-dollar"></i></div>
                <div class="stat-card-title">Billing Summary</div>
                <div class="billing-split">
                    <div class="billing-item">
                        <div class="billing-amount">₹{{ $totalPaid }}</div>
                        <div class="billing-label">Total Paid</div>
                    </div>
                    <div class="billing-divider"></div>
                    <div class="billing-item">
                        <div class="billing-amount danger">₹{{ $outstanding }}</div>
                        <div class="billing-label">Outstanding</div>
                    </div>
                </div>
                <a href="{{ route('patient.payment') }}" class="btn-text-link">
                    <i class="fas fa-history"></i> View Payment History <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        {{-- PathLabs Card --}}
        <div class="card">
            <div class="stat-card">
                <div class="stat-card-icon icon-teal"><i class="fas fa-flask"></i></div>
                <div class="stat-card-title">Available PathLabs</div>
                <div class="labs-count">{{ $franchiseCount }}</div>
                <div class="labs-sublabel">Labs in our network</div>
                <a href="{{ route('patient.Pathlab') }}" class="btn-outline-teal">
                    <i class="fas fa-search-location"></i> Find Nearest PathLab
                </a>
            </div>
        </div>

    </div>{{-- /stats-row --}}


    {{-- ── Upcoming Appointments ── --}}
    <div class="card section-card anim-3">
        <div class="section-card-header">
            <div class="section-card-header-left">
                <div class="section-icon icon-teal"><i class="fas fa-calendar-check"></i></div>
                <h5>Upcoming Appointments</h5>
            </div>
            <a href="{{ route('patient.upcoming.test') }}" class="btn-view-all">View All</a>
        </div>

        <div class="table-responsive">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Appointment</th>
                        <th>Date</th>
                        <th>PathLab</th>
                        <th>Location</th>
                        <th>Test</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($upcomingAppointments as $appointment)
                    <tr>
                        <td><span class="appt-id">{{ $appointment->appointment_id }}</span></td>
                        <td><span class="appt-date">{{ $appointment->appointment_date }}</span></td>
                        <td>
                            <div class="lab-name">{{ $appointment->franchise->lab_name ?? 'N/A' }}</div>
                        </td>
                        <td>
                            <div class="lab-name" style="font-weight:500;">{{ $appointment->franchise->lab_location ??
                                'N/A' }}</div>
                            <div class="lab-sub"><i class="fas fa-phone-alt"
                                    style="font-size:10px;margin-right:3px;"></i>{{ $appointment->franchise->contact ??
                                'N/A' }}</div>
                        </td>
                        <td><span class="test-name-pill">{{ $appointment->test->test_name ?? 'N/A' }}</span></td>
                        <td>
                            @php $s = strtolower($appointment->status); @endphp
                            <span
                                class="badge-status {{ $s === 'confirmed' ? 'badge-confirmed' : ($s === 'pending' ? 'badge-pending' : 'badge-cancelled') }}">
                                {{ $appointment->status }}
                            </span>
                        </td>
                        <td>
                            <div class="action-group">
                                <form action="{{ route('patient.upcomingtest.delete', $appointment->appointment_id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-cancel-sm">
                                        <i class="fas fa-times"></i> Cancel
                                    </button>
                                </form>
                                <button class="btn-reschedule-sm" data-bs-toggle="modal"
                                    data-bs-target="#rescheduleModal{{ $appointment->appointment_id }}">
                                    <i class="fas fa-calendar-alt"></i> Reschedule
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="fas fa-calendar-times"></i></div>
                                <h6>No Upcoming Appointments</h6>
                                <p>You have no scheduled tests right now.</p>
                                <a href="{{ route('patient.Pathlab') }}" class="btn-primary-action"
                                    style="display:inline-flex;">
                                    <i class="fas fa-plus-circle"></i> Book an Appointment
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>{{-- /appointments --}}


    {{-- ── Test History ── --}}
    <div class="card section-card anim-4">
        <div class="section-card-header">
            <div class="section-card-header-left">
                <div class="section-icon icon-navy"><i class="fas fa-history"></i></div>
                <h5>Recent Test History</h5>
            </div>
            <a href="{{ route('patient.history.test') }}" class="btn-view-all">View All</a>
        </div>

        <div class="table-responsive">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Appointment</th>
                        <th>Date</th>
                        <th>PathLab</th>
                        <th>Location</th>
                        <th>Test Name</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($testHistory as $history)
                    <tr>
                        <td><span class="appt-id">{{ $history->appointment_id }}</span></td>
                        <td><span class="appt-date">{{ $history->appointment_date }}</span></td>
                        <td>
                            <div class="lab-name">{{ $history->franchise->lab_name ?? 'N/A' }}</div>
                        </td>
                        <td>
                            <div style="font-size:13px;color:var(--text-secondary);">{{
                                $history->franchise->lab_location ?? 'N/A' }}</div>
                            <div class="lab-sub"><i class="fas fa-phone-alt"
                                    style="font-size:10px;margin-right:3px;"></i>{{ $history->franchise->contact ??
                                'N/A' }}</div>
                        </td>
                        <td><span class="test-name-pill">{{ $history->test->test_name ?? 'N/A' }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="fas fa-folder-open"></i></div>
                                <h6>No Test History</h6>
                                <p>Your completed tests will appear here.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>{{-- /history --}}

</div>{{-- /dash-wrap --}}


{{-- ── Reschedule Modals (unchanged logic) ── --}}
@foreach($upcomingAppointments as $appointment)
<div class="modal fade" id="rescheduleModal{{ $appointment->appointment_id }}" tabindex="-1"
    aria-labelledby="rescheduleModalLabel{{ $appointment->appointment_id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('appointment.reschedule', $appointment->appointment_id) }}">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rescheduleModalLabel{{ $appointment->appointment_id }}">
                        <i class="fas fa-calendar-alt me-2" style="opacity:.8;"></i>Reschedule Appointment
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p style="font-size:13px;color:var(--text-muted);margin-bottom:20px;">
                        Updating appointment <strong style="color:var(--teal);">{{ $appointment->appointment_id
                            }}</strong> — {{ $appointment->test->test_name ?? '' }}
                    </p>
                    <div class="mb-3">
                        <label for="appointment_date{{ $appointment->appointment_id }}" class="form-label">
                            New Appointment Date &amp; Time
                        </label>
                        <input type="datetime-local" name="appointment_date" class="form-control"
                            id="appointment_date{{ $appointment->appointment_id }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-modal-confirm">
                        <i class="fas fa-check me-1"></i> Confirm Reschedule
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach

@endsection