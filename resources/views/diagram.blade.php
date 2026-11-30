@extends('layouts.app')

@section('title', 'Diagram - Látogatottság városonként')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h3 class="mb-0">Összesített nézőszám városonként</h3>
    </div>
    <div class="card-body">
        <div style="max-width: 900px; margin: 0 auto;">
            <canvas id="moziDiagram"></canvas>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('moziDiagram');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($varosok),
            datasets: [{
                label: 'Összes nézőszám (fő)',
                data: @json($nezoszamok),
                backgroundColor: 'rgba(13, 110, 253, 0.7)',
                borderColor: 'rgba(13, 110, 253, 1)',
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
