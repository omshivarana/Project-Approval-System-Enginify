@extends('backend.layouts.master')

@section('main-content')

<!-- CARDS -->
<div class="row g-4">

    <!-- Total Submitted -->
    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Total Submitted Projects</h6>
            <h4>{{ $total }} (100%)</h4>
        </div>
    </div>

    <!-- Pending -->
    <div class="col-md-3">
        <div class="card shadow-sm p-3 bg-warning text-dark">
            <h6>Pending Projects</h6>
            <h4>{{ $pending }} ({{ $pendingPercent }}%)</h4>
        </div>
    </div>

    <!-- Approved -->
    <div class="col-md-3">
        <div class="card shadow-sm p-3 bg-success text-white">
            <h6>Approved Projects</h6>
            <h4>{{ $approved }} ({{ $approvedPercent }}%)</h4>
        </div>
    </div>

    <!-- Rejected -->
    <div class="col-md-3">
        <div class="card shadow-sm p-3 bg-danger text-white">
            <h6>Rejected Projects</h6>
            <h4>{{ $rejected }} ({{ $rejectedPercent }}%)</h4>
        </div>
    </div>

</div>


<!-- CHART SECTION -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card shadow-sm p-3">
            <h6>Project Status Overview</h6>
            <canvas id="projectChart"></canvas>
        </div>
    </div>
</div>



<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('projectChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Pending', 'Approved', 'Rejected'],
            datasets: [{
                label: 'Projects Count',
                data: [{{ $pending }}, {{ $approved }}, {{ $rejected }}],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

@endsection
