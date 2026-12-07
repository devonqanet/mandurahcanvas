@extends('admin.layouts.main')

@section('content')
<div class="container-fluid px-4">

    <h1 class="mt-4">Dashboard</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">
            Welcome back, {{ auth()->user()->name ?? 'Admin' }}
        </li>
    </ol>

    {{-- ================= STAT CARDS ================= --}}
    <div class="row">
        @foreach($cards as $card)
            <div class="col-xl-3 col-md-6">
                <div class="card bg-{{ $card['colour'] }} text-white mb-4">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-white-50">{{ $card['label'] }}</div>
                            <div class="fs-2 fw-bold lh-1">{{ number_format($card['total']) }}</div>
                            @if(! is_null($card['active']))
                                <div class="small mt-1">{{ number_format($card['active']) }} active</div>
                            @endif
                        </div>
                        <i class="fa-solid {{ $card['icon'] }} fa-2x opacity-50"></i>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ $card['url'] }}">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ================= CHARTS ================= --}}
    <div class="row">
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-line me-1"></i>
                    Content Added (Last 6 Months)
                </div>
                <div class="card-body">
                    <canvas id="contentChart" height="160"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-1"></i>
                    Services per Area
                </div>
                <div class="card-body">
                    @if(count($areaLabels))
                        <canvas id="areaChart" height="160"></canvas>
                    @else
                        <p class="text-muted mb-0">
                            No service areas yet.
                            <a href="{{ route('service.area.create') }}">Add one</a>
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ================= RECENT SERVICES ================= --}}
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>
                <i class="fas fa-table me-1"></i>
                Recently Updated Services
            </span>
            <a href="{{ route('services.create') }}" class="btn btn-sm btn-primary">+ Add Service</a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Service Area</th>
                        <th>Status</th>
                        <th>Last Updated</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentServices as $service)
                        <tr>
                            <td>{{ $service->title }}</td>
                            <td>{{ $service->serviceArea?->title ?? '—' }}</td>
                            <td>
                                @if($service->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $service->updated_at?->diffForHumans() }}</td>
                            <td>
                                <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-warning">Edit</a>
                                @if($service->status)
                                    <a href="{{ route('services.show', $service) }}" target="_blank" class="btn btn-sm btn-outline-secondary">View</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No services yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@section('script')

@if(session('success'))
    <script>
        window.addEventListener('load', function () {
            alertify.set('notifier', 'position', 'top-right');
            alertify.success(@json(session('success')));
        });
    </script>
@endif

@if(session('error'))
    <script>
        window.addEventListener('load', function () {
            Swal.fire({
                icon: 'error',
                title: 'Unauthorized',
                text: @json(session('error'))
            });
        });
    </script>
@endif

<script>
(function () {
    const monthLabels   = @json($monthLabels);
    const monthlySeries = @json($monthlySeries);
    const areaLabels    = @json($areaLabels);
    const areaCounts    = @json($areaCounts);

    const colours = ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#0dcaf0', '#6f42c1'];

    function draw() {
        const content = document.getElementById('contentChart');
        if (content) {
            new Chart(content, {
                type: 'line',
                data: {
                    labels: monthLabels,
                    datasets: Object.keys(monthlySeries).map((name, i) => ({
                        label: name,
                        data: monthlySeries[name],
                        borderColor: colours[i % colours.length],
                        backgroundColor: colours[i % colours.length],
                        tension: 0.3,
                        fill: false
                    }))
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        }

        const area = document.getElementById('areaChart');
        if (area) {
            new Chart(area, {
                type: 'bar',
                data: {
                    labels: areaLabels,
                    datasets: [{
                        label: 'Services',
                        data: areaCounts,
                        backgroundColor: '#0d6efd'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        }
    }

    // Use the layout's Chart.js if it's loaded; otherwise load v4 from CDN
    function ready() {
        if (window.Chart && Chart.version && parseInt(Chart.version) >= 3) {
            draw();
        } else {
            const s = document.createElement('script');
            s.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js';
            s.onload = draw;
            document.head.appendChild(s);
        }
    }

    if (document.readyState === 'complete') {
        ready();
    } else {
        window.addEventListener('load', ready);
    }
})();
</script>

@endsection
