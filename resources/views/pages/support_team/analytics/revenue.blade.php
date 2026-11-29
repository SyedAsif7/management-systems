@extends('layouts.master')
@section('page_title', 'Revenue Analytics')

@section('content')
<div class="row">
    <!-- Left Navigation Column (Matching Image 7) -->
    <div class="col-xl-2 col-lg-3 col-md-4">
        @include('pages.support_team.analytics.sidebar')
    </div>

    <!-- Main Content Column -->
    <div class="col-xl-10 col-lg-9 col-md-8">
        <div class="card shadow-sm border-0" style="border-radius: 12px; background: #FFFFFF; min-height: 580px;">
            <div class="card-body p-4">
                
                <!-- Header Toolbar: Title & Filters (Matching Image 7) -->
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center pb-3 border-bottom mb-4" style="gap: 16px;">
                    <div>
                        <h4 class="font-weight-bold mb-1 text-dark" style="font-size: 1.35rem; letter-spacing: -0.2px;">Revenue Analytics</h4>
                        <p class="text-muted small mb-0" style="font-size: 13px;">Track and analyze revenue data.</p>
                    </div>

                    <!-- Right Controls: Period Pills & Date Picker -->
                    <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                        <!-- Time Filter Pills -->
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="{{ route('admin.analytics.revenue', ['filter' => 'week']) }}" 
                               class="btn {{ $currentFilter == 'week' ? 'btn-primary' : 'btn-light border' }}" style="font-size: 12px;">Week</a>
                            <a href="{{ route('admin.analytics.revenue', ['filter' => 'month']) }}" 
                               class="btn {{ $currentFilter == 'month' ? 'btn-primary' : 'btn-light border' }}" style="font-size: 12px;">Month</a>
                            <a href="{{ route('admin.analytics.revenue', ['filter' => 'this_month']) }}" 
                               class="btn {{ $currentFilter == 'this_month' ? 'btn-primary' : 'btn-light border' }}" style="font-size: 12px;">This Month</a>
                            <a href="{{ route('admin.analytics.revenue', ['filter' => 'last_month']) }}" 
                               class="btn {{ $currentFilter == 'last_month' ? 'btn-primary' : 'btn-light border' }}" style="font-size: 12px;">Last Month</a>
                            <a href="{{ route('admin.analytics.revenue', ['filter' => 'all_time']) }}" 
                               class="btn {{ $currentFilter == 'all_time' ? 'btn-primary' : 'btn-light border' }}" style="font-size: 12px;">All Time</a>
                        </div>

                        <!-- Date Range Form -->
                        <form method="GET" action="{{ route('admin.analytics.revenue') }}" class="d-flex align-items-center">
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') ?: $start->format('Y-m-d') }}" style="font-size: 11px;">
                                <div class="input-group-prepend input-group-append">
                                    <span class="input-group-text px-1 bg-white border-left-0 border-right-0">-</span>
                                </div>
                                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') ?: $end->format('Y-m-d') }}" style="font-size: 11px;">
                                <div class="input-group-append">
                                    <button class="btn btn-dark" type="submit" title="Apply Date Filter" style="background: #3B2D71; border-color: #3B2D71;">
                                        <i class="icon-calendar3"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- KPI Metric Cards (Matching Image 7) -->
                <div class="row mb-4">
                    <!-- Total Revenue Card -->
                    <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
                        <div class="p-3 d-flex align-items-center justify-content-between" style="background: #F3F4F6; border-radius: 10px; border: 1px solid #E5E7EB;">
                            <div>
                                <span class="text-muted d-block font-weight-medium" style="font-size: 13px;">Total Revenue</span>
                                <h3 class="font-weight-bold text-dark mb-0 mt-1" style="font-size: 1.7rem;">₹ {{ number_format($totalRevenue, 0) }}</h3>
                            </div>
                            <div class="d-flex align-items-center justify-content-center rounded-circle" style="width: 48px; height: 48px; background: rgba(99, 102, 241, 0.15); color: #4F46E5;">
                                <i class="icon-wallet" style="font-size: 22px;"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Total Product Card -->
                    <div class="col-xl-3 col-md-6">
                        <div class="p-3 d-flex align-items-center justify-content-between" style="background: #F3F4F6; border-radius: 10px; border: 1px solid #E5E7EB;">
                            <div>
                                <span class="text-muted d-block font-weight-medium" style="font-size: 13px;">Total Product</span>
                                <h3 class="font-weight-bold text-dark mb-0 mt-1" style="font-size: 1.7rem;">{{ $totalProducts }}</h3>
                            </div>
                            <div class="d-flex align-items-center justify-content-center rounded-circle" style="width: 48px; height: 48px; background: rgba(99, 102, 241, 0.15); color: #4F46E5;">
                                <i class="icon-cart5" style="font-size: 22px;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Line Chart Card (Matching Image 7) -->
                <div class="border rounded p-3 mb-2" style="background: #FFFFFF; border-color: #F3F4F6 !important;">
                    <div style="height: 320px; position: relative;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const labels = {!! json_encode($chartLabels) !!};
        const dataValues = {!! json_encode($chartValues) !!};

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Revenue (₹)',
                    data: dataValues,
                    borderColor: '#0284C7',
                    backgroundColor: 'rgba(2, 132, 199, 0.08)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.3,
                    pointRadius: 3,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#0284C7'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1E293B',
                        padding: 10,
                        callbacks: {
                            label: function(context) {
                                return '₹ ' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 }, maxRotation: 45 }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: { size: 11 },
                            callback: function(value) {
                                return '₹' + value;
                            }
                        },
                        grid: { color: '#F1F5F9' }
                    }
                }
            }
        });
    });
</script>
@endsection
