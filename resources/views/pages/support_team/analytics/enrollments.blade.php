@extends('layouts.master')
@section('page_title', 'New Enrollment Analytics')

@section('content')
<div class="row">
    <div class="col-xl-2 col-lg-3 col-md-4">
        @include('pages.support_team.analytics.sidebar')
    </div>
    <div class="col-xl-10 col-lg-9 col-md-8">
        <div class="card shadow-sm border-0" style="border-radius: 12px; background: #FFFFFF; min-height: 580px;">
            <div class="card-body p-4">
                <div class="pb-3 border-bottom mb-4">
                    <h4 class="font-weight-bold mb-1 text-dark" style="font-size: 1.35rem;">New Enrollment Analytics</h4>
                    <p class="text-muted small mb-0">Track student admissions, course registrations, and scholarship allocations.</p>
                </div>
                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <div class="p-3 d-flex align-items-center justify-content-between" style="background: #F3F4F6; border-radius: 10px; border: 1px solid #E5E7EB;">
                            <div>
                                <span class="text-muted d-block small font-weight-medium">Total Enrollments</span>
                                <h3 class="font-weight-bold text-dark mb-0 mt-1">{{ $totalEnrollments }}</h3>
                            </div>
                            <i class="icon-books text-primary" style="font-size: 28px;"></i>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-3 d-flex align-items-center justify-content-between" style="background: #F3F4F6; border-radius: 10px; border: 1px solid #E5E7EB;">
                            <div>
                                <span class="text-muted d-block small font-weight-medium">Paid Enrollments</span>
                                <h3 class="font-weight-bold text-success mb-0 mt-1">{{ $paidEnrollments }}</h3>
                            </div>
                            <i class="icon-cash3 text-success" style="font-size: 28px;"></i>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-3 d-flex align-items-center justify-content-between" style="background: #F3F4F6; border-radius: 10px; border: 1px solid #E5E7EB;">
                            <div>
                                <span class="text-muted d-block small font-weight-medium">Free / Full Scholarship</span>
                                <h3 class="font-weight-bold text-info mb-0 mt-1">{{ $freeEnrollments }}</h3>
                            </div>
                            <i class="icon-gift text-info" style="font-size: 28px;"></i>
                        </div>
                    </div>
                </div>

                <div class="border rounded p-3 mb-2" style="background: #FFFFFF;">
                    <div style="height: 300px; position: relative;">
                        <canvas id="enrollmentChart"></canvas>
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
        new Chart(document.getElementById('enrollmentChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Enrollments',
                    data: {!! json_encode($chartValues) !!},
                    backgroundColor: '#16A34A',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 10.5 }, maxRotation: 45 } },
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });
    });
</script>
@endsection
