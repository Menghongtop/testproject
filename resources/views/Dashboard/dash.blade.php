@extends("Dashboard.Dashboard")

@section("title", "Dashboard")

@section("contents")
<div class="row g-4">

    <!-- Earnings (Monthly) Card -->
    <div class="col-md-3">
        <div class="card border-left-primary shadow h-100 py-2 animate__animated animate__fadeInUp">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                    Earnings (Monthly)
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">$40,000</div>
            </div>
        </div>
    </div>

    <!-- Earnings (Annual) Card -->
    <div class="col-md-3">
        <div class="card border-left-success shadow h-100 py-2 animate__animated animate__fadeInUp animate__delay-1s">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                    Earnings (Annual)
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">$215,000</div>
            </div>
        </div>
    </div>

    <!-- Tasks Card -->
    <div class="col-md-3">
        <div class="card border-left-info shadow h-100 py-2 animate__animated animate__fadeInUp animate__delay-2s">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                    Tasks
                </div>
                <div class="row no-gutters align-items-center">
                    <div class="col-auto">
                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">50%</div>
                    </div>
                    <div class="col">
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-info" role="progressbar"
                                 style="width: 50%" aria-valuenow="50" aria-valuemin="0"
                                 aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Requests Card -->
    <div class="col-md-3">
        <div class="card border-left-warning shadow h-100 py-2 animate__animated animate__fadeInUp animate__delay-3s">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                    Pending Requests
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">18</div>
            </div>
        </div>
    </div>
</div>

<!-- Chart Area -->
<div class="row mt-5">
    <div class="col-md-12">
        <div class="card shadow p-4">
            <h5 class="card-title d-flex align-items-center">
                <i class="fas fa-chart-line text-primary me-2 animate__animated animate__fadeInDown animate__slow"></i>
                Sales Overview
            </h5>
            <canvas id="salesChart" height="100"></canvas>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
            datasets: [{
                label: 'Sales',
                data: [12000, 15000, 13000, 18000, 22000],
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78, 115, 223, 0.1)',
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top'
                },
                title: {
                    display: false
                }
            }
        }
    });
</script>
@endsection
