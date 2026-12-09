@extends('layouts.master')
@section('page_title', 'Enquiries Records')

@section('content')

<div class="card shadow-sm" style="border-radius: 12px; overflow: hidden; border: 1px solid #E5E0D5;">
    <!-- Card Header -->
    <div class="card-header header-elements-inline py-3" style="background: linear-gradient(135deg, #044E3B 0%, #063D2E 100%); color: #FFFFFF;">
        <div>
            <h5 class="card-title text-white font-weight-bold mb-0">
                <i class="icon-user-check mr-2" style="color: #DFBA6B;"></i> Enquiries Records
            </h5>
            <small class="text-white-50">Inquiries submitted via storefront contact form, course pages & whatsapp assistance.</small>
        </div>
        <div class="header-elements">
            <span class="badge px-3 py-2" style="background: rgba(212, 175, 55, 0.25); color: #DFBA6B; border: 1px solid #D4AF37; font-weight: 700; font-size: 12px; border-radius: 20px;">
                Total: {{ $counts['all'] }}
            </span>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-body bg-light border-bottom py-3">
        <form method="GET" action="{{ route('admin.customers.enquiries') }}" class="row align-items-center">
            <!-- Status Filter Pills -->
            <div class="col-lg-6 col-md-12 mb-2 mb-lg-0">
                <div class="btn-group btn-group-sm" role="group">
                    <a href="{{ route('admin.customers.enquiries', ['status' => 'all', 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ ($status == 'all' || empty($status)) ? 'btn-success' : 'btn-outline-secondary' }}" style="border-radius: 6px 0 0 6px;">
                        All ({{ $counts['all'] }})
                    </a>
                    <a href="{{ route('admin.customers.enquiries', ['status' => 'new', 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ $status == 'new' ? 'btn-warning text-dark font-weight-bold' : 'btn-outline-secondary' }}">
                        New ({{ $counts['new'] }})
                    </a>
                    <a href="{{ route('admin.customers.enquiries', ['status' => 'contacted', 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ $status == 'contacted' ? 'btn-info' : 'btn-outline-secondary' }}">
                        Contacted ({{ $counts['contacted'] }})
                    </a>
                    <a href="{{ route('admin.customers.enquiries', ['status' => 'resolved', 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ $status == 'resolved' ? 'btn-success' : 'btn-outline-secondary' }}" style="border-radius: 0 6px 6px 0;">
                        Resolved ({{ $counts['resolved'] }})
                    </a>
                </div>
            </div>

            <!-- Search and Per Page Controls -->
            <div class="col-lg-6 col-md-12 d-flex justify-content-lg-end align-items-center">
                <div class="input-group input-group-sm mr-2" style="max-width: 260px;">
                    <input type="text" name="search" class="form-control" placeholder="Search by name, email..." value="{{ $search }}">
                    <div class="input-group-append">
                        <button class="btn btn-dark" type="submit"><i class="icon-search4"></i></button>
                    </div>
                </div>

                <select name="per_page" class="form-control form-control-sm" style="width: 85px;" onchange="this.form.submit()">
                    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10 / page</option>
                    <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25 / page</option>
                    <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50 / page</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Enquiries Data Table -->
    <div class="table-responsive">
        <table class="table table-hover mb-0" style="vertical-align: middle;">
            <thead style="background: #FAF8F2; border-bottom: 2px solid #E5E0D5;">
                <tr class="text-uppercase font-size-xs" style="color: #4A5568; letter-spacing: 0.5px;">
                    <th style="width: 200px;">Name</th>
                    <th style="width: 150px;">Phone Number</th>
                    <th style="width: 200px;">Email</th>
                    <th style="width: 160px;">Last Login</th>
                    <th>Message</th>
                    <th style="width: 110px;" class="text-center">Status</th>
                    <th style="width: 130px;" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enquiries as $enquiry)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="mr-2 rounded-circle text-white d-flex align-items-center justify-content-center font-weight-bold" 
                                 style="width: 34px; height: 34px; background: #044E3B; font-size: 12px; border: 1.5px solid #D4AF37;">
                                {{ strtoupper(substr($enquiry->name, 0, 2)) }}
                            </div>
                            <div>
                                <strong class="d-block text-dark font-size-sm">{{ $enquiry->name }}</strong>
                                <small class="text-muted">{{ $enquiry->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($enquiry->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $enquiry->phone) }}" target="_blank" class="text-success font-weight-semibold">
                                <i class="icon-phone mr-1"></i> {{ $enquiry->phone }}
                            </a>
                        @else
                            <span class="text-muted small">&mdash;</span>
                        @endif
                    </td>
                    <td>
                        @if($enquiry->email)
                            <a href="mailto:{{ $enquiry->email }}" class="text-primary font-size-sm">
                                <i class="icon-envelop mr-1"></i> {{ $enquiry->email }}
                            </a>
                        @else
                            <span class="text-muted small">&mdash;</span>
                        @endif
                    </td>
                    <td>
                        @if($enquiry->user && $enquiry->user->last_login_at)
                            <span class="text-dark font-size-sm font-family-monospace">
                                {{ $enquiry->user->last_login_at->format('Y-m-d ; H:i:s') }}
                            </span>
                        @else
                            <span class="badge badge-light border text-muted">Never / Guest</span>
                        @endif
                    </td>
                    <td>
                        <p class="mb-0 text-dark font-size-sm" style="max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $enquiry->message }}">
                            {{ $enquiry->message }}
                        </p>
                    </td>
                    <td class="text-center">
                        @if($enquiry->status === 'new')
                            <span class="badge badge-warning px-2 py-1 font-weight-bold">New</span>
                        @elseif($enquiry->status === 'contacted')
                            <span class="badge badge-info px-2 py-1">Contacted</span>
                        @else
                            <span class="badge badge-success px-2 py-1">Resolved</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-inline-flex">
                            <!-- View Modal Trigger -->
                            <button type="button" class="btn btn-sm btn-outline-dark mr-1" data-toggle="modal" data-target="#viewModal{{ $enquiry->id }}" title="View Details">
                                <i class="icon-eye"></i>
                            </button>

                            <!-- Mark Contacted -->
                            @if($enquiry->status === 'new')
                            <form method="POST" action="{{ route('admin.customers.enquiries.status', $enquiry->id) }}" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="contacted">
                                <button type="submit" class="btn btn-sm btn-outline-info mr-1" title="Mark as Contacted">
                                    <i class="icon-phone-wave"></i>
                                </button>
                            </form>
                            @endif

                            <!-- Mark Resolved -->
                            @if($enquiry->status !== 'resolved')
                            <form method="POST" action="{{ route('admin.customers.enquiries.status', $enquiry->id) }}" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="resolved">
                                <button type="submit" class="btn btn-sm btn-outline-success mr-1" title="Mark as Resolved">
                                    <i class="icon-checkmark4"></i>
                                </button>
                            </form>
                            @endif

                            <!-- Delete -->
                            <form method="POST" action="{{ route('admin.customers.enquiries.destroy', $enquiry->id) }}" class="d-inline" onsubmit="return confirm('Delete this enquiry record?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="icon-trash"></i>
                                </button>
                            </form>
                        </div>

                        <!-- MODAL: View Enquiry -->
                        <div class="modal fade text-left" id="viewModal{{ $enquiry->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
                                    <div class="modal-header py-3" style="background: #044E3B; color: #FFFFFF;">
                                        <h6 class="modal-title font-weight-bold text-white">
                                            <i class="icon-envelop mr-1"></i> Enquiry from {{ $enquiry->name }}
                                        </h6>
                                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="mb-3 p-3 rounded" style="background: #FAF8F2; border: 1px solid #E5E0D5;">
                                            <div class="row">
                                                <div class="col-6 mb-2">
                                                    <small class="text-muted d-block text-uppercase font-size-xs">Phone</small>
                                                    <strong>{{ $enquiry->phone ?: 'Not provided' }}</strong>
                                                </div>
                                                <div class="col-6 mb-2">
                                                    <small class="text-muted d-block text-uppercase font-size-xs">Email</small>
                                                    <strong>{{ $enquiry->email ?: 'Not provided' }}</strong>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted d-block text-uppercase font-size-xs">Submitted On</small>
                                                    <span>{{ $enquiry->created_at->format('d M Y, h:i A') }}</span>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted d-block text-uppercase font-size-xs">Current Status</small>
                                                    <span class="badge {{ $enquiry->status === 'resolved' ? 'badge-success' : ($enquiry->status === 'new' ? 'badge-warning text-dark' : 'badge-info') }}">
                                                        {{ ucfirst($enquiry->status) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="font-weight-bold text-dark mb-1">Message Content:</h6>
                                        <div class="p-3 bg-light rounded text-dark font-size-sm" style="line-height: 1.6; border-left: 4px solid #044E3B;">
                                            {!! nl2br(e($enquiry->message)) !!}
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light py-2">
                                        @if($enquiry->phone)
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $enquiry->phone) }}?text=Assalamu%20Alaikum%20{{ urlencode($enquiry->name) }},%20regarding%20your%20enquiry%20at%20AL-TAQWA%20Institute..." 
                                               target="_blank" class="btn btn-sm btn-success">
                                                <i class="icon-bubbles mr-1"></i> Reply on WhatsApp
                                            </a>
                                        @endif
                                        @if($enquiry->email)
                                            <a href="mailto:{{ $enquiry->email }}?subject=Regarding your enquiry at AL-TAQWA Institute" class="btn btn-sm btn-primary">
                                                <i class="icon-mail-read mr-1"></i> Reply via Email
                                            </a>
                                        @endif
                                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </td>
                </tr>
                @empty
                <!-- Empty State (Matching Reference Design) -->
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <div class="my-4">
                            <svg width="68" height="68" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="mb-3">
                                <rect x="14" y="10" width="36" height="48" rx="4" fill="#EDE9FE" stroke="#A78BFA" stroke-width="2"/>
                                <path d="M22 6H42V14H22V6Z" rx="2" fill="#6366F1" stroke="#4F46E5" stroke-width="2"/>
                                <circle cx="32" cy="10" r="2" fill="#FFFFFF"/>
                                <line x1="20" y1="22" x2="44" y2="22" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                                <line x1="20" y1="30" x2="44" y2="30" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                                <line x1="20" y1="38" x2="36" y2="38" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                            </svg>
                            <h5 class="font-weight-bold text-dark mb-1">No enquiries found</h5>
                            <p class="text-muted font-size-sm mb-0">There are no customer enquiries matching your criteria right now.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
    @if($enquiries->hasPages())
    <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-3">
        <span class="text-muted font-size-sm">
            Showing {{ $enquiries->firstItem() }} to {{ $enquiries->lastItem() }} of {{ $enquiries->total() }} entries
        </span>
        <div>
            {{ $enquiries->links() }}
        </div>
    </div>
    @endif
</div>

@endsection
