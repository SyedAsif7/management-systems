@extends('layouts.master')
@section('page_title', 'Certificate Management')

@section('styles')
<style>
    .cert-template-card {
        border-radius: 8px;
        border: 2px solid #E5E7EB;
        background: #FFFFFF;
        cursor: pointer;
        transition: all 0.25s ease;
        position: relative;
        overflow: hidden;
    }
    .cert-template-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        border-color: #6366F1;
    }
    .cert-template-card.active {
        border-color: #4F46E5;
        box-shadow: 0 0 0 1px #4F46E5;
    }
    .cert-badge-check {
        position: absolute;
        top: 8px;
        right: 8px;
        width: 22px;
        height: 22px;
        background: #4F46E5;
        color: #FFFFFF;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        box-shadow: 0 2px 6px rgba(79, 70, 229, 0.4);
    }
    .cert-preview-frame {
        aspect-ratio: 16 / 10;
        width: 100%;
        border-radius: 4px;
        padding: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        position: relative;
    }
</style>
@endsection

@section('content')
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px; background: #FFFFFF;">
    <div class="card-body p-4">
        
        <!-- SECTION 1: TEMPLATES (Matching Image 9) -->
        <div class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="font-weight-bold text-dark mb-0" style="font-size: 1.35rem; letter-spacing: -0.2px;">Templates</h4>
                <small class="text-muted">Click any template to set as the active Sanad layout for student completions.</small>
            </div>

            <!-- 5 Template Cards Grid (Matching Image 9) -->
            <div class="row">
                <!-- 1. Elegant White -->
                <div class="col-xl col-md-4 col-sm-6 mb-3">
                    <div class="cert-template-card p-2 {{ ($defaultTemplate && $defaultTemplate->code == 'elegant_white') ? 'active' : '' }}" onclick="setDefaultTemplate(1)">
                        @if($defaultTemplate && $defaultTemplate->code == 'elegant_white')
                            <div class="cert-badge-check"><i class="icon-checkmark3"></i></div>
                        @endif
                        <div class="cert-preview-frame" style="background: #FFFFFF; border: 2.5px double #0284C7;">
                            <div style="font-size: 7.5px; font-weight: 800; letter-spacing: 1px; color: #0369A1; text-transform: uppercase;">Certificate</div>
                            <div style="font-size: 5.5px; color: #64748B; margin-bottom: 4px;">OF ACHIEVEMENT</div>
                            <div style="font-size: 6px; font-weight: bold; color: #0F172A; text-decoration: underline;">SUBSCRIBER NAME</div>
                            <div style="font-size: 5px; color: #64748B; margin-top: 2px;">COURSE NAME</div>
                            <div class="mt-2 d-flex align-items-center justify-content-center" style="width: 14px; height: 14px; border-radius: 50%; background: #0284C7; color: #FFF; font-size: 6px;">★</div>
                        </div>
                        <div class="pt-2 px-1 text-center font-weight-semibold text-dark" style="font-size: 12.5px;">
                            Elegant White
                        </div>
                    </div>
                </div>

                <!-- 2. Modern Blue -->
                <div class="col-xl col-md-4 col-sm-6 mb-3">
                    <div class="cert-template-card p-2 {{ ($defaultTemplate && $defaultTemplate->code == 'modern_blue') ? 'active' : '' }}" onclick="setDefaultTemplate(2)">
                        @if($defaultTemplate && $defaultTemplate->code == 'modern_blue')
                            <div class="cert-badge-check"><i class="icon-checkmark3"></i></div>
                        @endif
                        <div class="cert-preview-frame" style="background: #0F172A; border: 2px solid #D4AF37;">
                            <div style="font-size: 7.5px; font-weight: 800; letter-spacing: 1px; color: #DFBA6B; text-transform: uppercase;">Certificate</div>
                            <div style="font-size: 5px; color: #94A3B8; margin-bottom: 4px;">OF ACHIEVEMENT</div>
                            <div style="font-size: 6px; font-weight: bold; color: #FFFFFF;">Subscriber Name</div>
                            <div style="font-size: 5px; color: #DFBA6B; margin-top: 2px;">COURSE NAME</div>
                            <div class="mt-2 d-flex align-items-center justify-content-center" style="width: 14px; height: 14px; border-radius: 50%; background: #D4AF37; color: #000; font-size: 6px;">✦</div>
                        </div>
                        <div class="pt-2 px-1 text-center font-weight-semibold text-dark" style="font-size: 12.5px;">
                            Modern Blue
                        </div>
                    </div>
                </div>

                <!-- 3. Academic Parchment -->
                <div class="col-xl col-md-4 col-sm-6 mb-3">
                    <div class="cert-template-card p-2 {{ ($defaultTemplate && $defaultTemplate->code == 'academic_parchment') ? 'active' : '' }}" onclick="setDefaultTemplate(3)">
                        @if($defaultTemplate && $defaultTemplate->code == 'academic_parchment')
                            <div class="cert-badge-check"><i class="icon-checkmark3"></i></div>
                        @endif
                        <div class="cert-preview-frame" style="background: #FEFCE8; border: 2px solid #CA8A04;">
                            <div style="font-size: 7.5px; font-weight: 800; letter-spacing: 1px; color: #854D0E;">Certificate</div>
                            <div style="font-size: 5px; color: #A16207; margin-bottom: 4px;">of Achievement</div>
                            <div style="font-size: 6px; font-weight: bold; color: #713F12; font-style: italic;">Subscriber Name</div>
                            <div style="font-size: 5px; color: #A16207; margin-top: 2px;">COURSE NAME</div>
                            <div class="mt-2 d-flex align-items-center justify-content-center" style="width: 14px; height: 14px; border-radius: 50%; background: #CA8A04; color: #FFF; font-size: 6px;">✦</div>
                        </div>
                        <div class="pt-2 px-1 text-center font-weight-semibold text-dark" style="font-size: 12.5px;">
                            Academic Parchment
                        </div>
                    </div>
                </div>

                <!-- 4. University Formal -->
                <div class="col-xl col-md-4 col-sm-6 mb-3">
                    <div class="cert-template-card p-2 {{ ($defaultTemplate && $defaultTemplate->code == 'university_formal') ? 'active' : '' }}" onclick="setDefaultTemplate(4)">
                        @if($defaultTemplate && $defaultTemplate->code == 'university_formal')
                            <div class="cert-badge-check"><i class="icon-checkmark3"></i></div>
                        @endif
                        <div class="cert-preview-frame" style="background: #022C22; border: 2px solid #059669;">
                            <div style="font-size: 7.5px; font-weight: 800; letter-spacing: 1px; color: #34D399; text-transform: uppercase;">Certificate</div>
                            <div style="font-size: 5px; color: #6EE7B7; margin-bottom: 4px;">OF ACHIEVEMENT</div>
                            <div style="font-size: 6px; font-weight: bold; color: #FFFFFF;">Subscriber Name</div>
                            <div style="font-size: 5px; color: #A7F3D0; margin-top: 2px;">COURSE NAME</div>
                            <div class="mt-2 d-flex align-items-center justify-content-center" style="width: 14px; height: 14px; border-radius: 50%; background: #059669; color: #FFF; font-size: 6px;">★</div>
                        </div>
                        <div class="pt-2 px-1 text-center font-weight-semibold text-dark" style="font-size: 12.5px;">
                            University Formal
                        </div>
                    </div>
                </div>

                <!-- 5. Corporate Executive -->
                <div class="col-xl col-md-4 col-sm-6 mb-3">
                    <div class="cert-template-card p-2 {{ ($defaultTemplate && $defaultTemplate->code == 'corporate_executive') ? 'active' : '' }}" onclick="setDefaultTemplate(5)">
                        @if($defaultTemplate && $defaultTemplate->code == 'corporate_executive')
                            <div class="cert-badge-check"><i class="icon-checkmark3"></i></div>
                        @endif
                        <div class="cert-preview-frame" style="background: #FFFFFF; border: 2.5px solid #1E293B; border-top: 4px solid #EA580C;">
                            <div style="font-size: 7.5px; font-weight: 800; letter-spacing: 1px; color: #1E293B; text-transform: uppercase;">Certificate</div>
                            <div style="font-size: 5px; color: #64748B; margin-bottom: 4px;">OF ACHIEVEMENT</div>
                            <div style="font-size: 6px; font-weight: bold; color: #EA580C;">Subscriber Name</div>
                            <div style="font-size: 5px; color: #64748B; margin-top: 2px;">COURSE NAME</div>
                            <div class="mt-2 d-flex align-items-center justify-content-center" style="width: 14px; height: 14px; border-radius: 50%; background: #1E293B; color: #FFF; font-size: 6px;">✦</div>
                        </div>
                        <div class="pt-2 px-1 text-center font-weight-semibold text-dark" style="font-size: 12.5px;">
                            Corporate Executive
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 2: CERTIFICATE RECORDS (Matching Image 9) -->
        <div class="pt-4 border-top">
            <!-- Header Toolbar: Title, View Switcher & Pagination Controls (Matching Image 9) -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4" style="gap: 16px;">
                <div>
                    <h4 class="font-weight-bold text-dark mb-1" style="font-size: 1.35rem; letter-spacing: -0.2px;">Certificate</h4>
                    <small class="text-muted">Issued Sanad certificates verified on blockchain & QR scan.</small>
                </div>

                <div class="d-flex align-items-center" style="gap: 12px;">
                    <!-- Search Input -->
                    <form method="GET" action="{{ route('admin.certificates.index') }}" class="d-flex align-items-center">
                        <div class="input-group input-group-sm" style="width: 220px;">
                            <input type="text" name="search" class="form-control" placeholder="Search student or course..." value="{{ $search }}">
                            <div class="input-group-append">
                                <button class="btn btn-dark" type="submit"><i class="icon-search4"></i></button>
                            </div>
                        </div>
                    </form>

                    <!-- View Switcher (Matching Image 9: Grid / List icon toggle) -->
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('admin.certificates.index', ['view' => 'grid', 'search' => $search]) }}" 
                           class="btn {{ $viewMode == 'grid' ? 'btn-primary' : 'btn-light border' }}" title="Grid View">
                            <i class="icon-grid"></i>
                        </a>
                        <a href="{{ route('admin.certificates.index', ['view' => 'table', 'search' => $search]) }}" 
                           class="btn {{ $viewMode == 'table' ? 'btn-primary' : 'btn-light border' }}" title="List View">
                            <i class="icon-list2"></i>
                        </a>
                    </div>

                    <!-- Per Page Dropdown (Matching Image 9) -->
                    <select class="form-control form-control-sm" style="width: 80px;" onchange="location.href='{{ route('admin.certificates.index') }}?per_page='+this.value+'&view={{ $viewMode }}'">
                        <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                    </select>
                </div>
            </div>

            <!-- Certificates List Display -->
            @if($viewMode == 'table')
                <!-- Table View -->
                <div class="table-responsive">
                    <table class="table table-hover mb-0" style="vertical-align: middle; font-size: 13.5px;">
                        <thead style="background: #F9FAFB;">
                            <tr class="text-uppercase text-muted font-size-xs">
                                <th>Student</th>
                                <th>Course / Sanad</th>
                                <th>Certificate Code</th>
                                <th>Issue Date</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($certificates as $cert)
                            @php
                                $certCode = $cert->order_id ?: ('ALT-' . str_pad($cert->id, 4, '0', STR_PAD_LEFT));
                            @endphp
                            <tr>
                                <td class="font-weight-bold text-dark">
                                    {{ $cert->student ? $cert->student->name : 'Syed Asif' }}<br>
                                    <small class="text-muted">{{ $cert->student ? $cert->student->email : '' }}</small>
                                </td>
                                <td>{{ $cert->course ? $cert->course->name : 'Islamic Studies Sanad' }}</td>
                                <td>
                                    <span class="badge badge-light border text-monospace font-weight-bold px-2 py-1">
                                        {{ $certCode }}
                                    </span>
                                </td>
                                <td class="text-muted small">{{ $cert->completed_at ? $cert->completed_at->format('M d, Y') : $cert->created_at->format('M d, Y') }}</td>
                                <td class="text-right">
                                    <a href="{{ route('storefront.download_certificate', $certCode) }}" class="btn btn-sm btn-outline-success mr-1" title="Download Official High-Res PDF">
                                        <i class="icon-download"></i> PDF
                                    </a>
                                    <a href="{{ route('storefront.verify_certificate', $certCode) }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Verify Online">
                                        <i class="icon-certificate"></i> Verify ↗
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <div class="text-center">
                                        <i class="icon-certificate text-muted opacity-50 mb-2" style="font-size: 38px;"></i>
                                        <h6 class="font-weight-bold text-dark">No Certificates Issued Yet</h6>
                                        <p class="small text-muted mb-0">Certificates are automatically generated when students complete accredited courses.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @else
                <!-- Grid View (Matching Image 9) -->
                <div class="row">
                    @forelse($certificates as $cert)
                    @php
                        $certCode = $cert->order_id ?: ('ALT-' . str_pad($cert->id, 4, '0', STR_PAD_LEFT));
                        $studentName = $cert->student ? $cert->student->name : 'Syed Asif';
                        $courseName = $cert->course ? $cert->course->name : 'Sanad in Islamic Sciences';
                    @endphp
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card h-100 shadow-sm border" style="border-radius: 10px; overflow: hidden; background: #FFFFFF;">
                            <div class="p-3 border-bottom d-flex align-items-center justify-content-between" style="background: #F8FAFC;">
                                <span class="badge text-monospace font-weight-bold" style="background: #E2E8F0; color: #1E293B;">
                                    {{ $certCode }}
                                </span>
                                <span class="small text-muted">
                                    <i class="icon-calendar2 mr-1"></i> {{ $cert->completed_at ? $cert->completed_at->format('M d, Y') : $cert->created_at->format('M d, Y') }}
                                </span>
                            </div>
                            <div class="p-3">
                                <h6 class="font-weight-bold text-dark mb-1 text-truncate" title="{{ $studentName }}">
                                    {{ $studentName }}
                                </h6>
                                <p class="small text-muted mb-3 text-truncate" title="{{ $courseName }}">
                                    <i class="icon-graduation2 mr-1 text-success"></i> {{ $courseName }}
                                </p>
                                <div class="d-flex align-items-center" style="gap: 8px;">
                                    <a href="{{ route('storefront.download_certificate', $certCode) }}" class="btn btn-sm btn-success font-weight-bold flex-fill text-center">
                                        <i class="icon-download mr-1"></i> Download PDF
                                    </a>
                                    <a href="{{ route('storefront.verify_certificate', $certCode) }}" target="_blank" class="btn btn-sm btn-outline-secondary font-weight-bold">
                                        Verify ↗
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <i class="icon-certificate text-muted opacity-50 mb-2" style="font-size: 42px;"></i>
                        <h6 class="font-weight-bold text-dark">No Certificates Issued Yet</h6>
                        <p class="small text-muted mb-0">Certificates are automatically generated when students complete accredited courses.</p>
                    </div>
                    @endforelse
                </div>
            @endif

            <!-- Pagination Controls (Matching Image 9: << < > >>) -->
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                <span class="small text-muted">
                    Showing {{ $certificates->firstItem() ?: 0 }} to {{ $certificates->lastItem() ?: 0 }} of {{ $certificates->total() }} entries
                </span>
                <div>
                    {{ $certificates->appends(['view' => $viewMode, 'search' => $search, 'per_page' => $perPage])->links() }}
                </div>
            </div>

        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    function setDefaultTemplate(id) {
        $.ajax({
            url: '{{ url("admin/certificates/set-default") }}/' + id,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(resp) {
                if (resp.success) {
                    $('.cert-template-card').removeClass('active');
                    $('.cert-template-card').find('.cert-badge-check').remove();
                    
                    // Reload to update visual badge
                    location.reload();
                }
            },
            error: function(err) {
                alert('Could not set template as default: ' + (err.responseJSON ? err.responseJSON.message : 'Error'));
            }
        });
    }
</script>
@endsection
