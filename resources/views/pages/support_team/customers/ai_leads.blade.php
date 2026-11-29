@extends('layouts.master')
@section('page_title', 'AI Lead Records')

@section('content')

<div class="card shadow-sm" style="border-radius: 12px; overflow: hidden; border: 1px solid #E5E0D5;">
    <!-- Card Header -->
    <div class="card-header header-elements-inline py-3" style="background: linear-gradient(135deg, #044E3B 0%, #063D2E 100%); color: #FFFFFF;">
        <div>
            <h5 class="card-title text-white font-weight-bold mb-0">
                <i class="icon-brain mr-2" style="color: #DFBA6B;"></i> AI Lead Records
            </h5>
            <small class="text-white-50">High-intent prospective learners captured via AI Course Assistant, WhatsApp inquiries, & abandoned checkouts.</small>
        </div>
        <div class="header-elements">
            <span class="badge px-3 py-2" style="background: rgba(212, 175, 55, 0.25); color: #DFBA6B; border: 1px solid #D4AF37; font-weight: 700; font-size: 12px; border-radius: 20px;">
                Total Leads: {{ $counts['all'] }}
            </span>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-body bg-light border-bottom py-3">
        <form method="GET" action="{{ route('admin.customers.ai_leads') }}" class="row align-items-center">
            <!-- Status Filter Pills -->
            <div class="col-lg-6 col-md-12 mb-2 mb-lg-0">
                <div class="btn-group btn-group-sm" role="group">
                    <a href="{{ route('admin.customers.ai_leads', ['status' => 'all', 'source' => $source, 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ ($status == 'all' || empty($status)) ? 'btn-success' : 'btn-outline-secondary' }}" style="border-radius: 6px 0 0 6px;">
                        All ({{ $counts['all'] }})
                    </a>
                    <a href="{{ route('admin.customers.ai_leads', ['status' => 'new', 'source' => $source, 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ $status == 'new' ? 'btn-primary text-white font-weight-bold' : 'btn-outline-secondary' }}">
                        New ({{ $counts['new'] }})
                    </a>
                    <a href="{{ route('admin.customers.ai_leads', ['status' => 'contacted', 'source' => $source, 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ $status == 'contacted' ? 'btn-info' : 'btn-outline-secondary' }}">
                        Contacted ({{ $counts['contacted'] }})
                    </a>
                    <a href="{{ route('admin.customers.ai_leads', ['status' => 'converted', 'source' => $source, 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ $status == 'converted' ? 'btn-success font-weight-bold' : 'btn-outline-secondary' }}">
                        Converted ({{ $counts['converted'] }})
                    </a>
                    <a href="{{ route('admin.customers.ai_leads', ['status' => 'cold', 'source' => $source, 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ $status == 'cold' ? 'btn-secondary' : 'btn-outline-secondary' }}" style="border-radius: 0 6px 6px 0;">
                        Cold ({{ $counts['cold'] }})
                    </a>
                </div>
            </div>

            <!-- Search, Source and Per Page Controls -->
            <div class="col-lg-6 col-md-12 d-flex justify-content-lg-end align-items-center flex-wrap" style="gap: 8px;">
                <select name="source" class="form-control form-control-sm" style="width: 140px;" onchange="this.form.submit()">
                    <option value="all">All Sources</option>
                    <option value="ai_assistant" {{ $source == 'ai_assistant' ? 'selected' : '' }}>AI Assistant</option>
                    <option value="whatsapp_widget" {{ $source == 'whatsapp_widget' ? 'selected' : '' }}>WhatsApp</option>
                    <option value="checkout_abandoned" {{ $source == 'checkout_abandoned' ? 'selected' : '' }}>Abandoned</option>
                </select>

                <div class="input-group input-group-sm" style="max-width: 220px;">
                    <input type="text" name="search" class="form-control" placeholder="Search lead..." value="{{ $search }}">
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

    <!-- AI Leads Data Table -->
    <div class="table-responsive">
        <table class="table table-hover mb-0" style="vertical-align: middle;">
            <thead style="background: #FAF8F2; border-bottom: 2px solid #E5E0D5;">
                <tr class="text-uppercase font-size-xs" style="color: #4A5568; letter-spacing: 0.5px;">
                    <th style="width: 180px;">Name</th>
                    <th style="width: 140px;">Phone</th>
                    <th style="width: 190px;">Email</th>
                    <th style="width: 210px;">Course Name</th>
                    <th style="width: 140px;">Source</th>
                    <th style="width: 150px;">Last Activity</th>
                    <th style="width: 110px;" class="text-center">Status</th>
                    <th style="width: 160px;" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="mr-2 rounded-circle text-white d-flex align-items-center justify-content-center font-weight-bold" 
                                 style="width: 32px; height: 32px; background: #6366F1; font-size: 11.5px;">
                                {{ strtoupper(substr($lead->name ?: 'AL', 0, 2)) }}
                            </div>
                            <div>
                                <strong class="d-block text-dark font-size-sm">{{ $lead->name ?: 'Prospective Learner' }}</strong>
                                @if($lead->notes)
                                    <small class="text-muted d-block text-truncate" style="max-width: 130px;" title="{{ $lead->notes }}">{{ $lead->notes }}</small>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($lead->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $lead->phone) }}" target="_blank" class="text-success font-weight-semibold font-size-sm">
                                <i class="icon-phone mr-1"></i> {{ $lead->phone }}
                            </a>
                        @else
                            <span class="text-muted small">&mdash;</span>
                        @endif
                    </td>
                    <td>
                        @if($lead->email)
                            <a href="mailto:{{ $lead->email }}" class="text-primary font-size-sm">
                                <i class="icon-envelop mr-1"></i> {{ $lead->email }}
                            </a>
                        @else
                            <span class="text-muted small">&mdash;</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-light border text-dark font-weight-semibold" style="font-size: 11.5px;">
                            {{ $lead->course_name ?: ($lead->my_class ? $lead->my_class->name : 'General Islamic Studies') }}
                        </span>
                    </td>
                    <td>
                        @if($lead->source === 'ai_assistant')
                            <span class="badge" style="background: #EDE9FE; color: #6366F1; font-weight: 600;"><i class="icon-atom mr-1"></i> AI Assistant</span>
                        @elseif($lead->source === 'whatsapp_widget')
                            <span class="badge" style="background: #DCFCE7; color: #16A34A; font-weight: 600;"><i class="icon-bubbles mr-1"></i> WhatsApp</span>
                        @else
                            <span class="badge" style="background: #FEF3C7; color: #D97706; font-weight: 600;"><i class="icon-cart-remove mr-1"></i> Abandoned</span>
                        @endif
                    </td>
                    <td>
                        <span class="text-muted font-size-sm font-family-monospace">
                            {{ $lead->last_activity ? $lead->last_activity->format('Y-m-d ; H:i') : $lead->created_at->format('Y-m-d ; H:i') }}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $lead->status_badge }} px-2 py-1 text-uppercase font-weight-bold" style="font-size: 10.5px;">
                            {{ $lead->status }}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="d-inline-flex" style="gap: 4px;">
                            <!-- Convert to Learner Button -->
                            @if($lead->status !== 'converted')
                            <form method="POST" action="{{ route('admin.customers.ai_leads.convert', $lead->id) }}" class="d-inline" onsubmit="return confirm('Convert this AI Lead into a full Student Account?');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" title="Convert to Learner" style="font-size: 11px; padding: 4px 8px;">
                                    <i class="icon-user-plus mr-1"></i> Convert
                                </button>
                            </form>
                            @else
                                <span class="badge badge-success px-2 py-1">Enrolled ✓</span>
                            @endif

                            <!-- Status Dropdown / Edit -->
                            <button type="button" class="btn btn-sm btn-outline-dark" data-toggle="modal" data-target="#statusModal{{ $lead->id }}" title="Update Status">
                                <i class="icon-pencil5"></i>
                            </button>

                            <!-- Delete -->
                            <form method="POST" action="{{ route('admin.customers.ai_leads.destroy', $lead->id) }}" class="d-inline" onsubmit="return confirm('Delete this lead record?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="icon-trash"></i>
                                </button>
                            </form>
                        </div>

                        <!-- MODAL: Update Lead Status -->
                        <div class="modal fade text-left" id="statusModal{{ $lead->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
                                    <form method="POST" action="{{ route('admin.customers.ai_leads.status', $lead->id) }}">
                                        @csrf
                                        <div class="modal-header py-3" style="background: #044E3B; color: #FFFFFF;">
                                            <h6 class="modal-title font-weight-bold text-white">
                                                <i class="icon-brain mr-1"></i> Update Lead: {{ $lead->name }}
                                            </h6>
                                            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="form-group mb-3">
                                                <label class="font-weight-bold text-dark small">Status</label>
                                                <select name="status" class="form-control">
                                                    <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>New</option>
                                                    <option value="contacted" {{ $lead->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                                                    <option value="converted" {{ $lead->status === 'converted' ? 'selected' : '' }}>Converted</option>
                                                    <option value="cold" {{ $lead->status === 'cold' ? 'selected' : '' }}>Cold</option>
                                                </select>
                                            </div>
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold text-dark small">Internal Notes & Remarks</label>
                                                <textarea name="notes" rows="3" class="form-control" placeholder="Add follow-up notes...">{{ $lead->notes }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light py-2">
                                            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-sm btn-success">Update Lead</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </td>
                </tr>
                @empty
                <!-- Empty State (Matching Reference Design: "No lead — There is no lead to show you right now.") -->
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <div class="my-4">
                            <svg width="68" height="68" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="mb-3">
                                <rect x="14" y="10" width="36" height="48" rx="4" fill="#EDE9FE" stroke="#A78BFA" stroke-width="2"/>
                                <path d="M22 6H42V14H22V6Z" rx="2" fill="#6366F1" stroke="#4F46E5" stroke-width="2"/>
                                <circle cx="32" cy="10" r="2" fill="#FFFFFF"/>
                                <line x1="20" y1="22" x2="44" y2="22" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                                <line x1="20" y1="30" x2="44" y2="30" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                                <line x1="20" y1="38" x2="36" y2="38" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                            </svg>
                            <h5 class="font-weight-bold text-dark mb-1">No lead</h5>
                            <p class="text-muted font-size-sm mb-0">There is no lead to show you right now.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
    @if($leads->hasPages())
    <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-3">
        <span class="text-muted font-size-sm">
            Showing {{ $leads->firstItem() }} to {{ $leads->lastItem() }} of {{ $leads->total() }} entries
        </span>
        <div>
            {{ $leads->links() }}
        </div>
    </div>
    @endif
</div>

@endsection
