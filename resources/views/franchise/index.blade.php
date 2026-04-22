@extends('franchise.layout.app')

@section('title', 'Franchise Dashboard')

@section('content')

<style>
    .quick-card {
        display: block;
        text-align: center;
        padding: 20px;
        background: #fff;
        border-radius: 12px;
        transition: 0.3s;
        text-decoration: none;
        color: #111;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .quick-card i {
        font-size: 22px;
        margin-bottom: 8px;
        color: #4f46e5;
    }

    .quick-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    .stat-card {
        border-radius: 12px;
        color: #fff;
        padding: 20px;
        position: relative;
        overflow: hidden;
    }

    .stat-card h6 {
        font-size: 14px;
        opacity: 0.9;
    }

    .stat-card h3 {
        font-weight: bold;
    }

    .stat-card-icon {
        position: absolute;
        right: 15px;
        top: 15px;
        font-size: 30px;
        opacity: 0.2;
    }

    /* Colors */
    .stat-card-primary {
        background: #4f46e5;
    }

    .stat-card-success {
        background: #22c55e;
    }

    .stat-card-warning {
        background: #f59e0b;
    }

    .stat-card-danger {
        background: #ef4444;
    }

    .stat-card-info {
        background: #0ea5e9;
    }

    .stat-card-secondary {
        background: #6b7280;
    }

    .stat-card-light {
        background: #fff;
        color: #111;
        border: 1px solid #eee;
    }
</style>

<div class="container-fluid py-4 px-4">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <!-- Dashboard Header -->
            <div class="row mb-4">
                <div class="col-12">
                    @if(!$reporttemplate && empty($profile['franchise_scanner']))
                    <div class="alert alert-warning" role="alert">
                        <strong>Warning!</strong> Please upload your report template and Payment scanner in the profile
                        section.
                    </div>
                    @elseif(!$reporttemplate)
                    <div class="alert alert-warning" role="alert">
                        <strong>Warning!</strong> Please upload your report template in the profile section.
                    </div>
                    @elseif(empty($profile['franchise_scanner']))
                    <div class="alert alert-warning" role="alert">
                        <strong>Warning!</strong> Please upload your Payment scanner in the profile section.
                    </div>
                    @endif
                </div>
                <div class="col-12">
                    <h3 class="fw-bold mb-1">Welcome, {{$profile['name']}}</h3>
                    <p class="text-muted">Here’s your lab performance overview</p>

                    <!-- Quick Actions -->
                    <div class="row mb-4">
                        <div class="col-md-2">
                            <a href="{{route('franchise.addpatients')}}" class="quick-card">
                                <i class="fas fa-user-plus"></i>
                                <p>Add Patient</p>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="{{route('franchise.add.test')}}" class="quick-card">
                                <i class="fas fa-vial"></i>
                                <p>New Test</p>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="{{route('franchise.report')}}" class="quick-card">
                                <i class="fas fa-file-medical"></i>
                                <p>Reports</p>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="{{route('franchise.transaction')}}" class="quick-card">
                                <i class="fas fa-rupee-sign"></i>
                                <p>Payments</p>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="{{route('franchise.appoint')}}" class="quick-card">
                                <i class="fas fa-calendar-check"></i>
                                <p>Appointments</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Key Stats -->
            <div class="row mb-4">
                <div class="col-md-4 mb-4">
                    <div class="stat-card stat-card-primary">
                        <div class="card-body">
                            <i class="fas fa-users stat-card-icon"></i>
                            <h6 class="stat-card-title">Total Patients</h6>
                            <h3 class="stat-card-value">{{$totalpatient}}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="stat-card stat-card-success">
                        <div class="card-body">
                            <i class="fas fa-flask stat-card-icon"></i>
                            <h6 class="stat-card-title">Total Tests</h6>
                            <h3 class="stat-card-value">{{$totalTests}}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="stat-card stat-card-warning">
                        <div class="card-body">
                            <i class="fas fa-file-invoice-dollar stat-card-icon"></i>
                            <h6 class="stat-card-title">Total Revenue</h6>
                            <h3 class="stat-card-value">₹{{$totalRevenue}}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="stat-card stat-card-danger">
                        <div class="card-body">
                            <i class="fas fa-heartbeat stat-card-icon"></i>
                            <h6 class="stat-card-title">Active Patients</h6>
                            <h3 class="stat-card-value">{{$activepatient}}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="stat-card stat-card-info">
                        <div class="card-body">
                            <i class="fas fa-exchange-alt stat-card-icon"></i>
                            <h6 class="stat-card-title">Total Transactions</h6>
                            <h3 class="stat-card-value">{{$totalPayments}}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="stat-card stat-card-secondary">
                        <div class="card-body">
                            <i class="fa-regular fa-calendar-check stat-card-icon"></i>
                            <h6 class="stat-card-title">Total Appointment</h6>
                            <h3 class="stat-card-value">{{$totalAppointments}}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Period Selector -->
            <div class="mb-3 period-selector">
                <div class="btn-group">
                    <button class="btn btn-outline-primary active" data-period="today">Today</button>
                    <button class="btn btn-outline-primary" data-period="week">This Week</button>
                    <button class="btn btn-outline-primary" data-period="month">This Month</button>
                    <button class="btn btn-outline-primary" data-period="year">This Year</button>
                </div>
            </div>

            <!-- Period Stats (Will toggle based on selection) -->
            <div class="row mt-4 period-stats" id="period-stats">
                <div class="col-12">
                    <div class="section-heading">
                        <i class="fas fa-calendar-alt section-icon"></i>
                        <h4>Today's Summary</h4>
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
        btn.addEventListener('click', function() {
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

    document.querySelectorAll('.btn-group .btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.btn-group .btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });

</script>

@endsection