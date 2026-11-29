@extends('layouts.master')
@section('page_title', 'Affiliate Reports')

@section('content')
<div class="row">
    <div class="col-xl-2 col-lg-3 col-md-4">
        @include('pages.support_team.analytics.sidebar')
    </div>
    <div class="col-xl-10 col-lg-9 col-md-8">
        <div class="card shadow-sm border-0" style="border-radius: 12px; background: #FFFFFF; min-height: 580px;">
            <div class="card-body p-4">
                <div class="pb-3 border-bottom mb-4">
                    <h4 class="font-weight-bold mb-1 text-dark" style="font-size: 1.35rem;">Affiliate & Referral Reports</h4>
                    <p class="text-muted small mb-0">Track student referrals and coupon partner incentives.</p>
                </div>
                <div class="text-center py-5">
                    <i class="icon-share4 text-muted mb-3" style="font-size: 48px; opacity: 0.5;"></i>
                    <h5 class="font-weight-bold text-dark">Affiliate Tracking Module Active</h5>
                    <p class="text-muted small mx-auto" style="max-width: 480px;">
                        Learner referral tracking and commission disbursement will appear here as coupon partners and students share enrollment links.
                    </p>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-success btn-sm font-weight-bold">
                        <i class="icon-ticket mr-1"></i> Manage Discount Coupons
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
