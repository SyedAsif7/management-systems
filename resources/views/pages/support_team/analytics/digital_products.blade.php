@extends('layouts.master')
@section('page_title', 'Digital Product Report')

@section('content')
<div class="row">
    <!-- Left Navigation Column (Matching Image 8) -->
    <div class="col-xl-2 col-lg-3 col-md-4">
        @include('pages.support_team.analytics.sidebar')
    </div>

    <!-- Main Content Column -->
    <div class="col-xl-10 col-lg-9 col-md-8">
        <div class="card shadow-sm border-0" style="border-radius: 12px; background: #FFFFFF; min-height: 580px;">
            <div class="card-body p-4">
                
                <!-- Header Toolbar: Title & Filters (Matching Image 8) -->
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center pb-3 border-bottom mb-3" style="gap: 16px;">
                    <div>
                        <h4 class="font-weight-bold mb-1 text-dark" style="font-size: 1.35rem; letter-spacing: -0.2px;">Digital Product Report</h4>
                        <p class="text-muted small mb-0" style="font-size: 13px;">Track and analyze digital product data.</p>
                    </div>

                    <!-- Right Controls: Period Pills & Date Picker -->
                    <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                        <!-- Time Filter Pills -->
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="{{ route('admin.analytics.digital_products', ['filter' => 'week']) }}" 
                               class="btn {{ $currentFilter == 'week' ? 'btn-primary' : 'btn-light border' }}" style="font-size: 12px;">Week</a>
                            <a href="{{ route('admin.analytics.digital_products', ['filter' => 'month']) }}" 
                               class="btn {{ $currentFilter == 'month' ? 'btn-primary' : 'btn-light border' }}" style="font-size: 12px;">Month</a>
                            <a href="{{ route('admin.analytics.digital_products', ['filter' => 'this_month']) }}" 
                               class="btn {{ $currentFilter == 'this_month' ? 'btn-primary' : 'btn-light border' }}" style="font-size: 12px;">This Month</a>
                            <a href="{{ route('admin.analytics.digital_products', ['filter' => 'last_month']) }}" 
                               class="btn {{ $currentFilter == 'last_month' ? 'btn-primary' : 'btn-light border' }}" style="font-size: 12px;">Last Month</a>
                            <a href="{{ route('admin.analytics.digital_products', ['filter' => 'all_time']) }}" 
                               class="btn {{ $currentFilter == 'all_time' ? 'btn-primary' : 'btn-light border' }}" style="font-size: 12px;">All Time</a>
                        </div>

                        <!-- Date Range Form -->
                        <form method="GET" action="{{ route('admin.analytics.digital_products') }}" class="d-flex align-items-center">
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

                <!-- Sub-Tabs: Reports / Transactions (Matching Image 8) -->
                <ul class="nav nav-tabs nav-tabs-bottom border-bottom mb-4" style="font-size: 14px;">
                    <li class="nav-item">
                        <a href="#tab-reports" class="nav-link active font-weight-bold" data-toggle="tab" style="color: #4F46E5;">
                            Reports
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tab-transactions" class="nav-link font-weight-medium text-muted" data-toggle="tab">
                            Transactions
                        </a>
                    </li>
                </ul>

                <div class="tab-content">
                    <!-- TAB 1: REPORTS -->
                    <div class="tab-pane fade show active" id="tab-reports">
                        <!-- 6 KPI Metric Cards (Matching Image 8) -->
                        <div class="row mb-4">
                            <!-- Card 1: Total Order -->
                            <div class="col-xl-4 col-md-6 mb-3">
                                <div class="p-3 d-flex align-items-center justify-content-between" style="background: #F3F4F6; border-radius: 10px; border: 1px solid #E5E7EB;">
                                    <div>
                                        <span class="text-muted d-block font-weight-medium" style="font-size: 12.5px;">Total Order</span>
                                        <h3 class="font-weight-bold text-dark mb-0 mt-1" style="font-size: 1.55rem;">{{ $totalOrder }}</h3>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-center rounded-circle" style="width: 44px; height: 44px; background: rgba(99, 102, 241, 0.15); color: #4F46E5;">
                                        <i class="icon-cart5" style="font-size: 20px;"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 2: Total Revenue -->
                            <div class="col-xl-4 col-md-6 mb-3">
                                <div class="p-3 d-flex align-items-center justify-content-between" style="background: #F3F4F6; border-radius: 10px; border: 1px solid #E5E7EB;">
                                    <div>
                                        <span class="text-muted d-block font-weight-medium" style="font-size: 12.5px;">Total Revenue</span>
                                        <h3 class="font-weight-bold text-dark mb-0 mt-1" style="font-size: 1.55rem;">₹ {{ number_format($totalRevenue, 0) }}</h3>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-center rounded-circle" style="width: 44px; height: 44px; background: rgba(99, 102, 241, 0.15); color: #4F46E5;">
                                        <i class="icon-wallet" style="font-size: 20px;"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 3: Confirmed Orders -->
                            <div class="col-xl-4 col-md-6 mb-3">
                                <div class="p-3 d-flex align-items-center justify-content-between" style="background: #F3F4F6; border-radius: 10px; border: 1px solid #E5E7EB;">
                                    <div>
                                        <span class="text-muted d-block font-weight-medium" style="font-size: 12.5px;">Confirmed Orders</span>
                                        <h3 class="font-weight-bold text-dark mb-0 mt-1" style="font-size: 1.55rem;">{{ $confirmedOrders }}</h3>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-center rounded-circle" style="width: 44px; height: 44px; background: rgba(99, 102, 241, 0.15); color: #4F46E5;">
                                        <i class="icon-cart5" style="font-size: 20px;"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 4: Delivered Orders -->
                            <div class="col-xl-4 col-md-6 mb-3">
                                <div class="p-3 d-flex align-items-center justify-content-between" style="background: #F3F4F6; border-radius: 10px; border: 1px solid #E5E7EB;">
                                    <div>
                                        <span class="text-muted d-block font-weight-medium" style="font-size: 12.5px;">Delivered Orders</span>
                                        <h3 class="font-weight-bold text-dark mb-0 mt-1" style="font-size: 1.55rem;">{{ $deliveredOrders }}</h3>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-center rounded-circle" style="width: 44px; height: 44px; background: rgba(99, 102, 241, 0.15); color: #4F46E5;">
                                        <i class="icon-wallet" style="font-size: 20px;"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 5: Confirmed Sales -->
                            <div class="col-xl-4 col-md-6 mb-3">
                                <div class="p-3 d-flex align-items-center justify-content-between" style="background: #F3F4F6; border-radius: 10px; border: 1px solid #E5E7EB;">
                                    <div>
                                        <span class="text-muted d-block font-weight-medium" style="font-size: 12.5px;">Confirmed Sales</span>
                                        <h3 class="font-weight-bold text-dark mb-0 mt-1" style="font-size: 1.55rem;">₹ {{ number_format($confirmedSales, 0) }}</h3>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-center rounded-circle" style="width: 44px; height: 44px; background: rgba(99, 102, 241, 0.15); color: #4F46E5;">
                                        <i class="icon-credit-card" style="font-size: 20px;"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 6: Delivered Sales -->
                            <div class="col-xl-4 col-md-6 mb-3">
                                <div class="p-3 d-flex align-items-center justify-content-between" style="background: #F3F4F6; border-radius: 10px; border: 1px solid #E5E7EB;">
                                    <div>
                                        <span class="text-muted d-block font-weight-medium" style="font-size: 12.5px;">Delivered Sales</span>
                                        <h3 class="font-weight-bold text-dark mb-0 mt-1" style="font-size: 1.55rem;">₹ {{ number_format($deliveredSales, 0) }}</h3>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-center rounded-circle" style="width: 44px; height: 44px; background: rgba(99, 102, 241, 0.15); color: #4F46E5;">
                                        <i class="icon-credit-card" style="font-size: 20px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Chart 1: Report (Orders Trend) (Matching Image 8) -->
                        <div class="mb-4">
                            <h6 class="font-weight-bold text-dark mb-2" style="font-size: 14px;">Report</h6>
                            <div class="border rounded p-3" style="background: #FFFFFF; border-color: #F3F4F6 !important;">
                                <div style="height: 220px; position: relative;">
                                    <canvas id="digitalOrdersChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Chart 2: Sales Trend (Matching Image 8) -->
                        <div>
                            <h6 class="font-weight-bold text-dark mb-2" style="font-size: 14px;">Sales</h6>
                            <div class="border rounded p-3" style="background: #FFFFFF; border-color: #F3F4F6 !important;">
                                <div style="height: 220px; position: relative;">
                                    <canvas id="digitalSalesChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: TRANSACTIONS -->
                    <div class="tab-pane fade" id="tab-transactions">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" style="vertical-align: middle; font-size: 13.5px;">
                                <thead style="background: #F9FAFB;">
                                    <tr class="text-uppercase text-muted font-size-xs">
                                        <th>Order No</th>
                                        <th>Product</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Payment</th>
                                        <th>Delivery</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transactions as $trx)
                                    <tr>
                                        <td class="font-weight-bold text-dark">{{ $trx->order_no }}</td>
                                        <td>{{ $trx->product ? $trx->product->name : 'Digital Resource' }}</td>
                                        <td>
                                            {{ $trx->customer_name ?: ($trx->user ? $trx->user->name : 'Guest User') }}<br>
                                            <small class="text-muted">{{ $trx->customer_email ?: ($trx->user ? $trx->user->email : '') }}</small>
                                        </td>
                                        <td class="font-weight-bold text-success">₹ {{ number_format($trx->amount, 2) }}</td>
                                        <td>
                                            <span class="badge {{ $trx->payment_status == 'completed' ? 'badge-success' : 'badge-warning' }}">
                                                {{ ucfirst($trx->payment_status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $trx->delivery_status == 'delivered' ? 'badge-primary' : 'badge-secondary' }}">
                                                {{ ucfirst($trx->delivery_status) }}
                                            </span>
                                        </td>
                                        <td class="text-muted small">{{ $trx->created_at->format('M d, Y H:i') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            No digital product transactions recorded in this period.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $transactions->links() }}
                        </div>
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
        const labels = {!! json_encode($chartLabels) !!};
        const orderValues = {!! json_encode($orderValues) !!};
        const salesValues = {!! json_encode($salesValues) !!};

        // Orders Chart
        new Chart(document.getElementById('digitalOrdersChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Orders',
                    data: orderValues,
                    borderColor: '#0284C7',
                    backgroundColor: 'rgba(2, 132, 199, 0.08)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    pointRadius: 2.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 10.5 }, maxRotation: 45 } },
                    y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 10.5 } }, grid: { color: '#F1F5F9' } }
                }
            }
        });

        // Sales Chart
        new Chart(document.getElementById('digitalSalesChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Sales (₹)',
                    data: salesValues,
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.08)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    pointRadius: 2.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 10.5 }, maxRotation: 45 } },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: { size: 10.5 },
                            callback: function(v) { return '₹' + v; }
                        },
                        grid: { color: '#F1F5F9' }
                    }
                }
            }
        });
    });
</script>
@endsection
