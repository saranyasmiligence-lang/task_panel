@extends('layouts.app')

@section('content')
<h2 class="mb-4">Task Dashboard</h2>

<div class="row g-4">

    @foreach(['OPEN','IN_PROGRESS','COMPLETED','VERIFIED','CANCELLED'] as $status)
    <div class="col-md-2 col-sm-4 col-6">
        <div class="card text-center shadow-sm bg-secondary text-white">
            <div class="card-body">
                <h5 class="card-title">{{ $status }}</h5>
                <p class="card-text fs-4">{{ $statusCounts[$status] ?? 0 }}</p>
            </div>
        </div>
    </div>
    @endforeach

    <div class="row g-3 d-flex align-items-stretch">
        <div class="col-6">
            <div class="card text-center shadow-sm border-success h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <h5 class="card-title">Average Resolution Time</h5>
                    <p class="card-text fs-4">{{ $avgResolutionTime ?? 'N/A' }} hours</p>
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="card text-center shadow-sm border-success h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('statusChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['OPEN','IN_PROGRESS','COMPLETED','VERIFIED','CANCELLED'],
            datasets: [{
                label: 'Task Count',
                data: [
                    {{ $statusCounts['OPEN'] ?? 0 }},
                    {{ $statusCounts['IN_PROGRESS'] ?? 0 }},
                    {{ $statusCounts['COMPLETED'] ?? 0 }},
                    {{ $statusCounts['VERIFIED'] ?? 0 }},
                    {{ $statusCounts['CANCELLED'] ?? 0 }},
                ],
                backgroundColor: 'rgba(54, 162, 235, 0.7)'
            }]
        }
    });
</script>

@endsection
