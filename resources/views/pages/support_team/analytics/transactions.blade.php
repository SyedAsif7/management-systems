@extends('layouts.master')
@section('page_title', 'Transaction Analytics')

@section('content')
<div class="row">
    <div class="col-xl-2 col-lg-3 col-md-4">
        @include('pages.support_team.analytics.sidebar')
    </div>
    <div class="col-xl-10 col-lg-9 col-md-8">
        <div class="card shadow-sm border-0" style="border-radius: 12px; background: #FFFFFF; min-height: 580px;">
            <div class="card-body p-4">
                <div class="pb-3 border-bottom mb-4">
                    <h4 class="font-weight-bold mb-1 text-dark" style="font-size: 1.35rem;">Transaction Ledger</h4>
                    <p class="text-muted small mb-0">Direct gateway and enrollment payment audit trail.</p>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0" style="font-size: 13.5px;">
                        <thead style="background: #F9FAFB;">
                            <tr class="text-uppercase text-muted font-size-xs">
                                <th>Order / Trx ID</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($enrollments as $enr)
                            <tr>
                                <td class="font-weight-bold text-dark">{{ $enr->transaction_id ?: $enr->order_id }}</td>
                                <td>{{ $enr->student ? $enr->student->name : 'N/A' }}</td>
                                <td>{{ $enr->course ? $enr->course->name : 'N/A' }}</td>
                                <td class="font-weight-bold text-success">₹ {{ number_format($enr->amount_paid, 2) }}</td>
                                <td><span class="badge badge-light border">{{ $enr->payment_method ?: 'Online Gateway' }}</span></td>
                                <td class="text-muted small">{{ $enr->created_at->format('M d, Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No transactions found in this period.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $enrollments->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
