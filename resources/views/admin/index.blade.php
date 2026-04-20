@extends('admin.layout.app')

@section('title', 'Admin Dashboard')

@section('content')

<style>
    /* ===== DASHBOARD TITLE ===== */
    .dashboard-title {
        font-weight: 600;
        color: #1F2937;
        letter-spacing: 0.3px;
    }

    /* ===== STAT CARDS (MAIN) ===== */
    .stat-card {
        border-radius: 14px;
        border: none;
        background: #ffffff;
        padding: 18px;
        height: 100%;
        position: relative;
        overflow: hidden;
        transition: all 0.25s ease;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.08);
    }

    /* Subtle top accent line */
    .stat-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        height: 4px;
        width: 100%;
        border-radius: 14px 14px 0 0;
    }

    /* Color Themes */
    .stat-card-primary::before {
        background: #2A7FFF;
    }

    .stat-card-success::before {
        background: #2EC4B6;
    }

    .stat-card-warning::before {
        background: #F59E0B;
    }

    .stat-card-danger::before {
        background: #EF4444;
    }

    .stat-card-info::before {
        background: #3B82F6;
    }

    .stat-card-secondary::before {
        background: #6B7280;
    }

    /* Icon */
    .stat-card-icon {
        font-size: 28px;
        color: #9CA3AF;
        margin-bottom: 12px;
    }

    /* Title */
    .stat-card-title {
        font-size: 13px;
        color: #6B7280;
        margin-bottom: 6px;
    }

    /* Value */
    .stat-card-value {
        font-size: 26px;
        font-weight: 600;
        color: #111827;
    }

    /* ===== LIGHT CARDS (PERIOD) ===== */
    .stat-card-light {
        background: #F9FAFB;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        text-align: center;
    }

    /* ===== SECTION HEADING ===== */
    .section-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .section-heading h4 {
        margin: 0;
        font-weight: 600;
        color: #1F2937;
    }

    .section-icon {
        color: #2A7FFF;
        font-size: 18px;
    }

    /* ===== PERIOD SELECTOR ===== */
    .period-selector {
        display: inline-flex;
        background: #ffffff;
        border-radius: 10px;
        padding: 5px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
    }

    .period-selector .btn {
        border: none;
        background: transparent;
        color: #6B7280;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.2s ease;
    }

    .period-selector .btn.active {
        background: #2A7FFF;
        color: #ffffff;
    }

    .period-selector .btn:hover {
        background: #EEF5FF;
        color: #2A7FFF;
    }
</style>

<div class="container-fluid py-4 px-4">
    <!-- Dashboard Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="dashboard-title">Healthcare Analytics Dashboard</h2>
        </div>
    </div>

    <!-- Key Stats -->
    <div class="row mb-4">
        <div class="col-md-4 mb-4">
            <div class="stat-card stat-card-primary">
                <div class="card-body">
                    <div class="d-flex flex-column">
                        <i class="fas fa-users stat-card-icon"></i>
                        <h6 class="stat-card-title">Total Patients</h6>
                        <h3 class="stat-card-value">{{$totalPatients}}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="stat-card stat-card-success">
                <div class="card-body">
                    <div class="d-flex flex-column">
                        <i class="fas fa-flask stat-card-icon"></i>
                        <h6 class="stat-card-title">Total Tests</h6>
                        <h3 class="stat-card-value">{{$totalTests}}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="stat-card stat-card-warning">
                <div class="card-body">
                    <div class="d-flex flex-column">
                        <i class="fas fa-file-invoice-dollar stat-card-icon"></i>
                        <h6 class="stat-card-title">Total Revenue</h6>
                        <h3 class="stat-card-value">₹{{$totalPayments}}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="stat-card stat-card-danger">
                <div class="card-body">
                    <div class="d-flex flex-column">
                        <i class="fas fa-heartbeat stat-card-icon"></i>
                        <h6 class="stat-card-title">Active Franchise</h6>
                        <h3 class="stat-card-value">{{$activeFranchises}}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="stat-card stat-card-info">
                <div class="card-body">
                    <div class="d-flex flex-column">
                        <i class="fas fa-exchange-alt stat-card-icon"></i>
                        <h6 class="stat-card-title">Total Transactions</h6>
                        <h3 class="stat-card-value">{{$totalTransaction}}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="stat-card stat-card-secondary">
                <div class="card-body">
                    <div class="d-flex flex-column">
                        <i class="fa-regular fa-calendar-check stat-card-icon"></i>
                        <h6 class="stat-card-title">Total Appointment</h6>
                        <h3 class="stat-card-value">{{$totalAppointments}}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Period Selector -->
    <div class="period-selector">
        <button class="btn active" data-period="today">Today</button>
        <button class="btn" data-period="week">This Week</button>
        <button class="btn" data-period="month">This Month</button>
        <button class="btn" data-period="year">This Year</button>
    </div>

    <!-- Period Stats (Will toggle based on selection) -->
    <div class="row mt-4 period-stats" id="period-stats">
        <div class="col-12">
            <div class="section-heading">
                <i class="fas fa-calendar-alt section-icon"></i>
                <h4>Today’s Clinical Summary</h4>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="stat-card stat-card-light">
                <div class="card-body">
                    <h6 class="stat-card-title">New Patients</h6>
                    <h3 class="stat-card-value">0</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="stat-card stat-card-light">
                <div class="card-body">
                    <h6 class="stat-card-title">Tests Conducted</h6>
                    <h3 class="stat-card-value">0</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="stat-card stat-card-light">
                <div class="card-body">
                    <h6 class="stat-card-title">Revenue</h6>
                    <h3 class="stat-card-value">₹0</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="stat-card stat-card-light">
                <div class="card-body">
                    <h6 class="stat-card-title">Reports Generated</h6>
                    <h3 class="stat-card-value">0</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const allStats = {
        today: {
            new_patients: @json($summaryToday['newPatients']),
            tests_conducted: @json($summaryToday['testsConducted']),
            revenue: @json($summaryToday['revenue']),
            reports_generated: @json($summaryToday['reportsGenerated']),
        },
        week: {
            new_patients: @json($summaryWeek['newPatients']),
            tests_conducted: @json($summaryWeek['testsConducted']),
            revenue: @json($summaryWeek['revenue']),
            reports_generated: @json($summaryWeek['reportsGenerated']),
        },
        month: {
            new_patients: @json($summaryMonth['newPatients']),
            tests_conducted: @json($summaryMonth['testsConducted']),
            revenue: @json($summaryMonth['revenue']),
            reports_generated: @json($summaryMonth['reportsGenerated']),
        },
        year: {
            new_patients: @json($summaryYear['newPatients']),
            tests_conducted: @json($summaryYear['testsConducted']),
            revenue: @json($summaryYear['revenue']),
            reports_generated: @json($summaryYear['reportsGenerated']),
        }
    };

    document.querySelectorAll('.period-selector .btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.period-selector .btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const period = this.dataset.period;
            const heading = document.querySelector('.section-heading h4');
            const labels = {
                today: "Today's Summary",
                week: "This Week's Summary",
                month: "This Month's Summary",
                year: "This Year's Summary"
            };
            heading.textContent = labels[period];

            const data = allStats[period];
            updatePeriodStats([
                data.new_patients,
                data.tests_conducted,
                data.revenue,
                data.reports_generated
            ]);
        });
    });

    function updatePeriodStats(data) {
        const statValues = document.querySelectorAll('#period-stats .stat-card-value');
        statValues[0].textContent = data[0];
        statValues[1].textContent = data[1];
        statValues[2].textContent = '₹' + Number(data[2]).toLocaleString();
        statValues[3].textContent = data[3];
    }

    // Trigger default
    document.querySelector('.period-selector .btn[data-period="today"]').click();
</script>


@endsection