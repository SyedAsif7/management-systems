@extends('layouts.master')
@section('page_title', 'Active User Analytics')

@section('content')
<div class="row">
    <div class="col-xl-2 col-lg-3 col-md-4">
        @include('pages.support_team.analytics.sidebar')
    </div>
    <div class="col-xl-10 col-lg-9 col-md-8">
        <div class="card shadow-sm border-0" style="border-radius: 12px; background: #FFFFFF; min-height: 580px;">
            <div class="card-body p-4">
                <div class="pb-3 border-bottom mb-4">
                    <h4 class="font-weight-bold mb-1 text-dark" style="font-size: 1.35rem;">Active User Analytics</h4>
                    <p class="text-muted small mb-0">Track student and scholar activity across LMS & storefront.</p>
                </div>
                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <div class="p-3 d-flex align-items-center justify-content-between" style="background: #F3F4F6; border-radius: 10px; border: 1px solid #E5E7EB;">
                            <div>
                                <span class="text-muted d-block small font-weight-medium">Total Active Accounts</span>
                                <h3 class="font-weight-bold text-dark mb-0 mt-1">{{ $totalActive }}</h3>
                            </div>
                            <i class="icon-users4 text-primary" style="font-size: 28px;"></i>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-3 d-flex align-items-center justify-content-between" style="background: #F3F4F6; border-radius: 10px; border: 1px solid #E5E7EB;">
                            <div>
                                <span class="text-muted d-block small font-weight-medium">Active Students</span>
                                <h3 class="font-weight-bold text-success mb-0 mt-1">{{ $studentsActive }}</h3>
                            </div>
                            <i class="icon-graduation2 text-success" style="font-size: 28px;"></i>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-3 d-flex align-items-center justify-content-between" style="background: #F3F4F6; border-radius: 10px; border: 1px solid #E5E7EB;">
                            <div>
                                <span class="text-muted d-block small font-weight-medium">Active Scholars / Faculty</span>
                                <h3 class="font-weight-bold text-warning mb-0 mt-1">{{ $teachersActive }}</h3>
                            </div>
                            <i class="icon-user-tie text-warning" style="font-size: 28px;"></i>
                        </div>
                    </div>
                </div>
                <div class="alert alert-info py-3 px-4 border-0" style="background: #F0FDF4; border-left: 4px solid #16A34A !important; border-radius: 8px;">
                    <h6 class="font-weight-bold text-dark mb-1"><i class="icon-info22 text-success mr-2"></i> Realtime Session Tracking Active</h6>
                    <p class="small text-muted mb-0">Active users represent verified learners and teachers interacting with live sessions, course modules, or Zikr sanctuary.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
