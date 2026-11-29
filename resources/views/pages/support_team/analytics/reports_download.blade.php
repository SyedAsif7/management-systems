@extends('layouts.master')
@section('page_title', 'Reports Download')

@section('content')
<div class="row">
    <div class="col-xl-2 col-lg-3 col-md-4">
        @include('pages.support_team.analytics.sidebar')
    </div>
    <div class="col-xl-10 col-lg-9 col-md-8">
        <div class="card shadow-sm border-0" style="border-radius: 12px; background: #FFFFFF; min-height: 580px;">
            <div class="card-body p-4">
                <div class="pb-3 border-bottom mb-4">
                    <h4 class="font-weight-bold mb-1 text-dark" style="font-size: 1.35rem;">Reports Download</h4>
                    <p class="text-muted small mb-0">Export comprehensive operational, academic and revenue audits.</p>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3 d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="font-weight-bold mb-1 text-dark">Learners & Admissions Ledger</h6>
                                <p class="small text-muted mb-0">Complete list of registered students with contact & course info.</p>
                            </div>
                            <a href="{{ route('admin.learners.export') }}" class="btn btn-outline-success btn-sm font-weight-bold">
                                <i class="icon-download mr-1"></i> CSV
                            </a>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3 d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="font-weight-bold mb-1 text-dark">Tuition & Financial Receipts</h6>
                                <p class="small text-muted mb-0">Audited tuition records, refunds, and gateway settlement logs.</p>
                            </div>
                            <a href="{{ route('payments.manage') }}" class="btn btn-outline-primary btn-sm font-weight-bold">
                                <i class="icon-file-text2 mr-1"></i> View
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
