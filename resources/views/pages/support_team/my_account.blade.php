@extends('layouts.master')
@section('page_title', 'My Account & Profile')

@section('content')
@php
    $hasPasswordError = $errors->hasAny(['current_password', 'password', 'password_confirmation', 'totp_code', 'email_2fa_code', 'two_factor_password']);
    $activeTab = ($hasPasswordError || request('tab') === 'security' || session('my_account_tab') === 'security' || session()->has('2fa_recovery_codes')) ? 'security' : 'profile';
    $totalMaterialsCount = $storeOrders->count() + $courseMaterials->count();
@endphp

<style>
    .profile-hero-header {
        background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%);
        color: #FFFFFF;
        padding: 1.75rem 1.25rem 1.4rem;
        text-align: center;
        position: relative;
        border-bottom: 3px solid #C9A35A;
    }
    .profile-avatar-wrap {
        width: 108px;
        height: 108px;
        margin: 0 auto 0.85rem;
        position: relative;
    }
    .profile-avatar-img {
        width: 108px;
        height: 108px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #C9A35A;
        background: #FFFFFF;
        box-shadow: 0 6px 18px rgba(0,0,0,0.22);
    }
    .profile-role-badge {
        background: rgba(201, 163, 90, 0.22);
        color: #DFBA6B;
        border: 1px solid #C9A35A;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 9999px;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    .profile-stat-box {
        background: #FAF9F5;
        border: 1px solid #E6E0D3;
        border-radius: 10px;
        padding: 0.6rem 0.4rem;
        text-align: center;
    }
    .profile-stat-num {
        font-size: 1.2rem;
        font-weight: 800;
        color: #063D2E;
        line-height: 1.15;
    }
    .profile-stat-label {
        font-size: 0.68rem;
        color: #64748B;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-top: 2px;
    }
    .profile-info-row {
        display: flex;
        align-items: flex-start;
        padding: 0.55rem 0;
        border-bottom: 1px dashed #ECE8DE;
        font-size: 0.84rem;
    }
    .profile-info-row:last-child {
        border-bottom: none;
    }
    .profile-info-icon {
        width: 26px;
        color: #0A5C45;
        flex-shrink: 0;
        margin-top: 2px;
    }
    .profile-tabs-scroll {
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        border-bottom: 1px solid #E2E8F0;
        background: #F8FAFC;
    }
    .profile-tabs-scroll::-webkit-scrollbar {
        display: none;
    }
    .profile-tabs-scroll .nav-link {
        white-space: nowrap;
        color: #475569;
        font-weight: 600;
        font-size: 0.86rem;
        padding: 0.9rem 1.1rem;
        border: none;
        border-bottom: 3px solid transparent;
        border-radius: 0;
    }
    .profile-tabs-scroll .nav-link.active {
        color: #063D2E !important;
        background: #FFFFFF;
        border-bottom-color: #C9A35A !important;
    }
    .profile-section-title {
        color: #063D2E;
        font-weight: 700;
        font-size: 0.92rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding-bottom: 0.45rem;
        margin-bottom: 1rem;
        border-bottom: 2px solid #F1EDE3;
    }
</style>

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 10px;">
    <strong><i class="icon-warning22 mr-1"></i> Please check the form below:</strong>
    <ul class="mb-0 mt-1 pl-3">
        @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
</div>
@endif

<div class="row">
    {{-- LEFT COLUMN: Profile Summary & Identity Card --}}
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm mb-4" style="border-radius: 14px; overflow: hidden; border: 1px solid #E5E0D5;">
            <div class="profile-hero-header">
                <div class="profile-avatar-wrap">
                    <img id="sidebarCardAvatarPreview"
                         src="{{ $my->photo }}"
                         onerror="this.src='{{ asset('global_assets/images/user.png') }}'"
                         alt="{{ $my->name }}"
                         class="profile-avatar-img">
                </div>
                <h5 class="font-weight-bold text-white mb-1">{{ $my->name }}</h5>
                @if($my->username)
                    <div class="font-size-xs mb-2" style="color: rgba(255,255,255,0.78);">{{ '@' . $my->username }}</div>
                @endif
                <div class="d-flex justify-content-center align-items-center flex-wrap" style="gap: 6px;">
                    <span class="profile-role-badge">
                        {{ $my->user_type === 'student' ? 'Talib-ul-Ilm (Student)' : ucwords(str_replace('_', ' ', $my->user_type)) }}
                    </span>
                    <span class="badge {{ ($my->is_active ?? true) ? 'badge-success' : 'badge-secondary' }}" style="border-radius: 9999px; font-size: 0.7rem;">
                        {{ ($my->is_active ?? true) ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>

            <div class="card-body p-3">
                {{-- 3 Real Activity KPIs + Non-Duplicated Membership Metadata --}}
                <div class="row mx-n1 mb-3">
                    <div class="col-4 px-1">
                        <div class="profile-stat-box">
                            <div class="profile-stat-num">{{ $enrollments->count() }}</div>
                            <div class="profile-stat-label">Courses</div>
                        </div>
                    </div>
                    <div class="col-4 px-1">
                        <div class="profile-stat-box">
                            <div class="profile-stat-num">{{ $totalMaterialsCount }}</div>
                            <div class="profile-stat-label">Materials</div>
                        </div>
                    </div>
                    <div class="col-4 px-1">
                        <div class="profile-stat-box">
                            <div class="profile-stat-num">{{ $certificates->count() }}</div>
                            <div class="profile-stat-label">Sanads</div>
                        </div>
                    </div>
                </div>

                <div class="px-1">
                    <div class="profile-info-row">
                        <span class="profile-info-icon"><i class="icon-vcard"></i></span>
                        <div>
                            <div class="font-size-xs text-muted">Member ID</div>
                            <div class="font-weight-semibold text-dark"><code>{{ $my->code }}</code></div>
                        </div>
                    </div>
                    @if($my->created_at)
                    <div class="profile-info-row">
                        <span class="profile-info-icon"><i class="icon-calendar2"></i></span>
                        <div>
                            <div class="font-size-xs text-muted">Member Since</div>
                            <div class="font-weight-semibold text-dark">{{ $my->created_at->format('d M Y') }}</div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT COLUMN: Clean 3-Tab Categorized Workspace --}}
    <div class="col-lg-8">
        <div class="card shadow-sm" style="border-radius: 14px; overflow: hidden; border: 1px solid #E5E0D5;">
            <ul class="nav nav-tabs profile-tabs-scroll" role="tablist">
                <li class="nav-item">
                    <a href="#tab-profile" class="nav-link {{ $activeTab === 'profile' ? 'active' : '' }}" data-toggle="tab" role="tab">
                        <i class="icon-user-check mr-1"></i> Profile &amp; Details
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#tab-purchases" class="nav-link" data-toggle="tab" role="tab">
                        <i class="icon-books mr-1"></i> Courses &amp; Purchases
                        <span class="badge badge-light border ml-1">{{ $enrollments->count() + $totalMaterialsCount }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#tab-security" class="nav-link {{ $activeTab === 'security' ? 'active' : '' }}" data-toggle="tab" role="tab">
                        <i class="icon-lock2 mr-1"></i> Password &amp; Security
                    </a>
                </li>
            </ul>

            <div class="card-body p-3 p-md-4">
                <div class="tab-content">

                    {{-- TAB 1: PROFILE & DETAILS --}}
                    <div class="tab-pane fade {{ $activeTab === 'profile' ? 'show active' : '' }}" id="tab-profile" role="tabpanel">
                        <div id="profileClientAlert" class="alert alert-danger d-none" role="alert" style="border-radius: 8px; font-size: 13px;"></div>
                        <form id="profileUpdateForm" enctype="multipart/form-data" method="post" action="{{ route('my_account.update') }}">
                            @csrf
                            @method('put')

                            {{-- Compact Profile Photo Upload Bar --}}
                            <div class="p-3 rounded mb-4 d-flex flex-column flex-sm-row align-items-center justify-content-between" style="background: #FAF9F5; border: 1px dashed #C9A35A; gap: 1rem;">
                                <div>
                                    <div class="font-weight-bold text-dark"><i class="icon-camera mr-1" style="color: #063D2E;"></i> Update Profile Picture</div>
                                    <small class="text-muted d-block">JPG, PNG, GIF or WEBP &middot; Automatically optimized on save (max 2 MB)</small>
                                </div>
                                <div class="w-100 w-sm-auto text-sm-right">
                                    <label for="profilePhotoInput" class="btn btn-sm font-weight-bold mb-0 text-white" style="cursor: pointer; border-radius: 8px; background: #063D2E; border: 1px solid #C9A35A;">
                                        <i class="icon-upload4 mr-1"></i> Choose Photo
                                    </label>
                                    <input id="profilePhotoInput" accept="image/jpeg,image/png,image/gif,image/webp" type="file" name="photo" class="d-none">
                                    <div id="selectedPhotoName" class="small text-muted mt-1"></div>
                                </div>
                            </div>

                            {{-- Personal Information --}}
                            <div class="profile-section-title">
                                <i class="icon-profile mr-1"></i> Personal Information
                            </div>
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label for="name" class="font-weight-semibold">Full Name <span class="text-danger">*</span></label>
                                    <input id="name" name="name" type="text" value="{{ old('name', $my->name) }}" required class="form-control">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="parent_name" class="font-weight-semibold">Father's / Parent's Name</label>
                                    <input id="parent_name" name="parent_name" type="text" value="{{ old('parent_name', $my->parent_name) }}" class="form-control" placeholder="Required for Marksheet / Sanad">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="username" class="font-weight-semibold">Username</label>
                                    <input id="username" name="username" type="text" value="{{ old('username', $my->username) }}" class="form-control" placeholder="Letters, numbers, dashes">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="gender" class="font-weight-semibold">Gender</label>
                                    <select id="gender" name="gender" class="form-control">
                                        <option value="">Select Gender</option>
                                        <option value="Male" {{ old('gender', $my->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ old('gender', $my->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                                        <option value="Prefer not to say" {{ old('gender', $my->gender) === 'Prefer not to say' ? 'selected' : '' }}>Prefer not to say</option>
                                    </select>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="dob" class="font-weight-semibold">Date of Birth</label>
                                    <input id="dob" name="dob" type="date" value="{{ old('dob', $my->dob) }}" max="{{ date('Y-m-d') }}" class="form-control">
                                </div>
                                @if($bloodGroups->isNotEmpty())
                                <div class="col-md-4 form-group">
                                    <label for="bg_id" class="font-weight-semibold">Blood Group</label>
                                    <select id="bg_id" name="bg_id" class="form-control">
                                        <option value="">Select</option>
                                        @foreach($bloodGroups as $bg)
                                            <option value="{{ $bg->id }}" {{ (string) old('bg_id', $my->bg_id) === (string) $bg->id ? 'selected' : '' }}>{{ $bg->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @endif
                            </div>

                            {{-- Contact & Location Information --}}
                            <div class="profile-section-title mt-2">
                                <i class="icon-address-book mr-1"></i> Contact &amp; Address Details
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="email" class="font-weight-semibold">Email Address <span class="text-danger">*</span></label>
                                    <input id="email" name="email" type="email" value="{{ old('email', $my->email) }}" required maxlength="100" class="form-control">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="phone" class="font-weight-semibold">Mobile / WhatsApp Number</label>
                                    <input id="phone" name="phone" type="tel" inputmode="tel" maxlength="18" oninput="this.value=this.value.replace(/[^0-9+\s\-()]/g,'')" value="{{ old('phone', $my->phone) }}" class="form-control" placeholder="+91 90769 99639">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="phone2" class="font-weight-semibold">Alternate / Guardian Phone</label>
                                    <input id="phone2" name="phone2" type="tel" inputmode="tel" maxlength="18" oninput="this.value=this.value.replace(/[^0-9+\s\-()]/g,'')" value="{{ old('phone2', $my->phone2) }}" class="form-control" placeholder="Optional backup number">
                                </div>
                                @if($nationalities->isNotEmpty())
                                <div class="col-md-6 form-group">
                                    <label for="nal_id" class="font-weight-semibold">Country / Nationality</label>
                                    <select id="nal_id" name="nal_id" class="form-control">
                                        <option value="">Select Country</option>
                                        @foreach($nationalities as $nal)
                                            <option value="{{ $nal->id }}" {{ (string) old('nal_id', $my->nal_id) === (string) $nal->id ? 'selected' : '' }}>{{ $nal->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @endif
                                @if($states->isNotEmpty())
                                <div class="col-md-6 form-group">
                                    <label for="state_id" class="font-weight-semibold">State / Province</label>
                                    <select id="state_id" name="state_id" class="form-control">
                                        <option value="">Select State</option>
                                        @foreach($states as $st)
                                            <option value="{{ $st->id }}" {{ (string) old('state_id', $my->state_id) === (string) $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @endif
                                <div class="col-md-12 form-group">
                                    <label for="address" class="font-weight-semibold">Full Residential Address</label>
                                    <textarea id="address" name="address" rows="2" class="form-control" placeholder="Street, City, State, PIN / Postal Code">{{ old('address', $my->address) }}</textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end pt-2">
                                <button type="submit" id="saveProfileBtn" class="btn font-weight-bold text-white px-4 py-2 shadow-sm" style="background: #063D2E; border: 1.5px solid #C9A35A; border-radius: 8px;">
                                    <i class="icon-checkmark3 mr-1"></i> Save Profile Changes
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- TAB 2: COURSES, STORE MATERIALS & PAYMENT HISTORY (Categorized) --}}
                    <div class="tab-pane fade" id="tab-purchases" role="tabpanel">
                        <div class="profile-section-title d-flex justify-content-between align-items-center">
                            <span><i class="icon-books mr-1"></i> Courses Bought ({{ $enrollments->count() }})</span>
                            <a href="{{ route('storefront.courses') }}" class="btn btn-xs font-weight-bold text-white" style="background:#063D2E; border-radius:6px;">
                                Browse Catalog
                            </a>
                        </div>

                        @if($enrollments->isNotEmpty())
                            <div class="row">
                                @foreach($enrollments as $enr)
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100 border mb-0" style="border-radius: 12px; overflow: hidden; background: #FAF9F5;">
                                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                                            <div>
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <span class="badge {{ $enr->status === 'completed' ? 'badge-success' : ($enr->status === 'active' ? 'badge-primary' : 'badge-secondary') }}">
                                                        {{ ucfirst($enr->status) }}
                                                    </span>
                                                    <span class="font-weight-bold" style="color: #063D2E;">
                                                        {{ (float) $enr->amount_paid > 0 ? '₹' . number_format($enr->amount_paid, 2) : 'Free / 100% Off' }}
                                                    </span>
                                                </div>
                                                <h6 class="font-weight-bold mb-1" style="color: #063D2E;">
                                                    {{ $enr->course ? $enr->course->name : 'Course #' . $enr->my_class_id }}
                                                </h6>
                                                <div class="small text-muted mb-2">
                                                    <div><i class="icon-users4 mr-1"></i> Cohort: <strong>{{ $enr->batch ? $enr->batch->name : 'Standard Batch' }}</strong></div>
                                                    <div><i class="icon-calendar2 mr-1"></i> Purchased: {{ $enr->created_at ? $enr->created_at->format('d M Y') : 'N/A' }}</div>
                                                    <div><i class="icon-hash mr-1"></i> Ref: <code>{{ $enr->order_id ?: ('#' . $enr->id) }}</code></div>
                                                </div>
                                            </div>
                                            <div class="pt-2 border-top d-flex flex-wrap" style="gap: 6px;">
                                                @if($enr->course && $enr->course->slug)
                                                    <a href="{{ route('storefront.course_detail', $enr->course->slug) }}" class="btn btn-xs btn-primary font-weight-bold">
                                                        <i class="icon-book3 mr-1"></i> Enter Course
                                                    </a>
                                                @endif
                                                <a href="{{ route('live_sessions.index') }}" class="btn btn-xs btn-success font-weight-bold">
                                                    <i class="icon-video-camera mr-1"></i> Live Classes
                                                </a>
                                                @if($enr->order_id)
                                                    <a href="{{ route('storefront.verify_certificate', $enr->order_id) }}" target="_blank" class="btn btn-xs btn-outline-warning text-dark font-weight-bold">
                                                        <i class="icon-certificate mr-1"></i> Sanad
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5 px-3 rounded" style="background: #FAF9F5; border: 1px dashed #CBD5E1;">
                                <i class="icon-graduation2 icon-3x text-muted mb-2"></i>
                                <h6 class="font-weight-bold text-dark">No Courses Purchased Yet</h6>
                                <p class="text-muted small mb-3">Once you enroll in a free or paid course, it will appear here with direct access and receipts.</p>
                                <a href="{{ route('storefront.courses') }}" class="btn btn-sm btn-success font-weight-bold">
                                    Explore Islamic Courses
                                </a>
                            </div>
                        @endif
                        <div class="profile-section-title mt-4">
                            <i class="icon-bag mr-1"></i> Store &amp; Materials ({{ $totalMaterialsCount }})
                        </div>

                        @if($storeOrders->isNotEmpty())
                            <div class="list-group mb-4">
                                @foreach($storeOrders as $item)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="font-weight-bold text-dark">{{ $item->title ?? $item->name ?? ('Order #' . ($item->id ?? '')) }}</div>
                                        <small class="text-muted">Ordered: {{ isset($item->created_at) ? \Carbon\Carbon::parse($item->created_at)->format('d M Y') : 'N/A' }}</small>
                                    </div>
                                    <span class="badge badge-success">{{ ucfirst($item->status ?? 'Confirmed') }}</span>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-4 text-center rounded mb-4" style="background: #FAF9F5; border: 1px dashed #CBD5E1;">
                                <i class="icon-bag icon-2x text-muted mb-2"></i>
                                <h6 class="font-weight-bold text-dark mb-1">No Store Materials Purchased Yet</h6>
                                <p class="text-muted small mb-3">Books, workbooks, and learning kits taken from the AL-TAQWA Store will be tracked here.</p>
                                <a href="{{ route('storefront.store') }}" class="btn btn-sm btn-outline-success font-weight-bold">
                                    <i class="icon-store2 mr-1"></i> Visit AL-TAQWA Store
                                </a>
                            </div>
                        @endif

                        <div class="profile-section-title">
                            <i class="icon-file-pdf mr-1"></i> Course Study Notes &amp; Session Replays
                        </div>

                        @if($courseMaterials->isNotEmpty())
                            <div class="list-group">
                                @foreach($courseMaterials as $mat)
                                <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
                                    <div>
                                        <div class="font-weight-bold text-dark">{{ $mat->title }}</div>
                                        <small class="text-muted">
                                            {{ ($mat->section && $mat->section->my_class) ? $mat->section->my_class->name : 'Course Session' }}
                                            @if($mat->session_date)
                                                &middot; {{ $mat->session_date->format('d M Y') }}
                                            @endif
                                        </small>
                                    </div>
                                    <div class="d-flex flex-wrap" style="gap: 6px;">
                                        @if($mat->notes_pdf_url)
                                            <a href="{{ $mat->notes_pdf_url }}" target="_blank" class="btn btn-xs btn-outline-primary font-weight-bold">
                                                <i class="icon-file-pdf mr-1"></i> Study Notes PDF
                                            </a>
                                        @endif
                                        @if($mat->recording_url)
                                            <a href="{{ $mat->recording_url }}" target="_blank" class="btn btn-xs btn-outline-danger font-weight-bold">
                                                <i class="icon-play3 mr-1"></i> Class Replay
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-3 text-center rounded bg-light border text-muted small">
                                No class notes PDFs or lecture replays attached to your enrolled batches yet.
                            </div>
                        @endif
                        <div class="profile-section-title mt-4">
                            <i class="icon-cash3 mr-1"></i> Payment History ({{ $paymentHistory->count() }})
                        </div>

                        @if($paymentHistory->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-hover table-sm mb-0">
                                    <thead class="bg-light">
                                        <tr class="font-size-xs text-uppercase text-muted">
                                            <th>Reference</th>
                                            <th>Program / Item</th>
                                            <th>Type</th>
                                            <th>Amount</th>
                                            <th>Date</th>
                                            <th>Receipt</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($paymentHistory as $pay)
                                        <tr>
                                            <td><code>{{ $pay->ref }}</code></td>
                                            <td class="font-weight-semibold text-dark">{{ $pay->item }}</td>
                                            <td><span class="badge badge-light border">{{ $pay->category }}</span></td>
                                            <td class="font-weight-bold" style="color: #063D2E;">
                                                {{ $pay->amount > 0 ? '₹' . number_format($pay->amount, 2) : '₹0.00' }}
                                            </td>
                                            <td class="text-muted small">{{ $pay->date ? $pay->date->format('d M Y') : 'N/A' }}</td>
                                            <td>
                                                @if(!empty($pay->certificate_code))
                                                    <a href="{{ route('storefront.verify_certificate', $pay->certificate_code) }}" target="_blank" class="btn btn-xs btn-outline-dark">
                                                        Sanad ↗
                                                    </a>
                                                @else
                                                    <span class="text-muted small">{{ $pay->status }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="p-4 text-center rounded" style="background: #FAF9F5; border: 1px dashed #CBD5E1;">
                                <i class="icon-cash3 icon-2x text-muted mb-2"></i>
                                <p class="text-muted small mb-0">No payments or order receipts recorded on your account yet.</p>
                            </div>
                        @endif
                    </div>

                    {{-- TAB 5: PASSWORD & SECURITY --}}
                    <div class="tab-pane fade {{ $activeTab === 'security' ? 'show active' : '' }}" id="tab-security" role="tabpanel">
                        <div class="p-3 rounded mb-4 d-flex flex-wrap justify-content-between align-items-center" style="background: #F8FAFC; border: 1px solid #E2E8F0; gap: 10px;">
                            <div>
                                <div class="font-weight-bold text-dark"><i class="icon-shield-check text-success mr-1"></i> Account Security Status</div>
                                <small class="text-muted">
                                    Email: <strong>{{ $my->email_verified_at ? 'Verified' : 'Pending Verification' }}</strong>
                                    @if($my->last_login_at)
                                        &middot; Last Sign-In: {{ $my->last_login_at->format('d M Y, h:i A') }}
                                    @endif
                                </small>
                            </div>
                            <span class="badge badge-success px-2 py-1">Protected Session</span>
                        </div>

                        <div class="profile-section-title">
                            <i class="icon-key mr-1"></i> Update Password
                        </div>
                        <form method="post" action="{{ route('my_account.change_pass') }}">
                            @csrf
                            @method('put')

                            <div class="form-group row">
                                <label for="current_password" class="col-lg-3 col-form-label font-weight-semibold">Current Password <span class="text-danger">*</span></label>
                                <div class="col-lg-9">
                                    <input id="current_password" name="current_password" required type="password" class="form-control">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="password" class="col-lg-3 col-form-label font-weight-semibold">New Password <span class="text-danger">*</span></label>
                                <div class="col-lg-9">
                                    <input id="password" name="password" required type="password" class="form-control" minlength="6">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="password_confirmation" class="col-lg-3 col-form-label font-weight-semibold">Confirm Password <span class="text-danger">*</span></label>
                                <div class="col-lg-9">
                                    <input id="password_confirmation" name="password_confirmation" required type="password" class="form-control" minlength="6">
                                </div>
                            </div>

                            <div class="text-right">
                                <button type="submit" class="btn font-weight-bold text-white px-4 py-2 shadow-sm" style="background: #063D2E; border: 1.5px solid #C9A35A; border-radius: 8px;">
                                    Update Password <i class="icon-paperplane ml-2"></i>
                                </button>
                            </div>
                        </form>

                        @if(\App\Services\TwoFactorService::isStaffEligible($my))
                            @php
                                $twoFaEnabled = \App\Services\TwoFactorService::isEnabledForUser($my);
                                $twoFaMethod = $my->two_factor_method ?: 'email';
                                $staff2faEnforced = \App\Services\TwoFactorService::isStaff2faEnforced();
                                $remainingRecovery = count(\App\Services\TwoFactorService::getRecoveryCodes($my));
                                $flashedCodes = session('2fa_recovery_codes');
                            @endphp
                            <hr class="my-4">
                            <div class="profile-section-title d-flex align-items-center justify-content-between flex-wrap" style="gap: 8px;">
                                <span><i class="icon-shield-check mr-1"></i> Two-Factor Authentication (Teacher &amp; Admin 2FA)</span>
                                @if($twoFaEnabled)
                                    <span class="badge badge-success px-2 py-1">
                                        ACTIVE &middot; {{ $twoFaMethod === 'authenticator' ? 'Authenticator App' : 'Email OTP' }}
                                    </span>
                                @else
                                    <span class="badge badge-warning text-dark px-2 py-1">Not Enabled</span>
                                @endif
                            </div>

                            @if($staff2faEnforced)
                                <div class="alert alert-info py-2 px-3 small" style="border-radius: 8px;">
                                    <i class="icon-info22 mr-1"></i> Institute security policy currently requires Two-Factor Authentication on all Teacher and Admin accounts.
                                </div>
                            @endif

                            @if(!empty($flashedCodes) && is_array($flashedCodes))
                                <div class="p-3 rounded mb-3" style="background: #FAF8F2; border: 2px solid #C9A35A;">
                                    <div class="font-weight-bold text-dark mb-1"><i class="icon-lifebuoy mr-1 text-warning"></i> Save Your One-Time Backup Recovery Codes</div>
                                    <p class="small text-muted mb-2">Store these 8 codes safely. Each code can be used once if you lose access to your Authenticator App or Email.</p>
                                    <div class="row">
                                        @foreach($flashedCodes as $rc)
                                            <div class="col-6 col-sm-3 mb-2">
                                                <code class="d-block text-center py-1 font-weight-bold" style="background: #FFFFFF; border: 1px solid #D9E2DC; border-radius: 6px; color: #063D2E;">{{ $rc }}</code>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="row">
                                {{-- Option 1: Authenticator App (TOTP) --}}
                                <div class="col-md-6 mb-3">
                                    <div class="p-3 rounded h-100" style="background: #FAF9F5; border: 1px solid #E5E0D5;">
                                        <div class="font-weight-bold text-dark mb-1">
                                            <i class="icon-mobile mr-1" style="color: #063D2E;"></i> Authenticator App (TOTP)
                                        </div>
                                        <p class="small text-muted mb-2">Use Google Authenticator, Authy, or Microsoft Authenticator for offline 6-digit login codes.</p>

                                        <button type="button" id="btnPrepareTotp" class="btn btn-sm font-weight-bold text-white mb-2" style="background: #063D2E; border: 1px solid #C9A35A; border-radius: 8px;">
                                            <i class="icon-qrcode mr-1"></i> {{ ($twoFaEnabled && $twoFaMethod === 'authenticator') ? 'Rotate Authenticator QR' : 'Set Up Authenticator App' }}
                                        </button>

                                        <div id="totpSetupBox" class="mt-2 d-none p-2 rounded" style="background: #FFFFFF; border: 1px dashed #C9A35A;">
                                            <div class="text-center mb-2">
                                                <img id="totpQrImg" src="" alt="TOTP QR Code" style="width: 150px; height: 150px; border-radius: 8px;" class="mb-1">
                                                <div class="small text-muted">Manual Key: <code id="totpManualSecret" class="font-weight-bold"></code></div>
                                            </div>
                                            <form method="POST" action="{{ route('my_account.2fa.auth_confirm') }}">
                                                @csrf
                                                <div class="input-group input-group-sm">
                                                    <input type="text" name="totp_code" maxlength="6" inputmode="numeric" required class="form-control" placeholder="6-digit app code">
                                                    <div class="input-group-append">
                                                        <button type="submit" class="btn font-weight-bold text-white" style="background: #063D2E;">Verify &amp; Enable</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        @error('totp_code')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Option 2: Email Verification Code --}}
                                <div class="col-md-6 mb-3">
                                    <div class="p-3 rounded h-100" style="background: #FAF9F5; border: 1px solid #E5E0D5;">
                                        <div class="font-weight-bold text-dark mb-1">
                                            <i class="icon-mail5 mr-1" style="color: #063D2E;"></i> Email Verification Code (OTP)
                                        </div>
                                        <p class="small text-muted mb-2">Receive a 6-digit one-time code at <strong>{{ $my->email }}</strong> on each sign-in.</p>
                                        @if(\Illuminate\Support\Str::endsWith(strtolower((string) $my->email), ['@admin.com', '@teacher.com']))
                                            <div class="small text-warning mb-2"><i class="icon-warning22 mr-1"></i> Update your profile email to a real inbox before using Email 2FA.</div>
                                        @endif

                                        <form method="POST" action="{{ route('my_account.2fa.email_send') }}" class="mb-2">
                                            @csrf
                                            <button type="submit" class="btn btn-sm font-weight-bold" style="background: #EAF4EF; color: #063D2E; border: 1px solid #063D2E; border-radius: 8px;">
                                                <i class="icon-paperplane mr-1"></i> Send Confirmation Code to Email
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('my_account.2fa.email_enable') }}">
                                            @csrf
                                            <div class="input-group input-group-sm">
                                                <input type="text" name="email_2fa_code" maxlength="6" inputmode="numeric" required class="form-control" placeholder="Enter 6-digit email code">
                                                <div class="input-group-append">
                                                    <button type="submit" class="btn font-weight-bold text-white" style="background: #063D2E;">Verify &amp; Enable</button>
                                                </div>
                                            </div>
                                        </form>
                                        @error('email_2fa_code')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            @if($twoFaEnabled)
                                <div class="p-3 rounded mt-1" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between mb-2" style="gap: 8px;">
                                        <span class="small font-weight-bold text-dark">Manage Active 2FA ({{ $remainingRecovery }} backup codes unused)</span>
                                    </div>
                                    @error('two_factor_password')
                                        <div class="text-danger small mb-2">{{ $message }}</div>
                                    @enderror
                                    <div class="row">
                                        <div class="col-md-6 mb-2 mb-md-0">
                                            <form method="POST" action="{{ route('my_account.2fa.recovery_codes') }}">
                                                @csrf
                                                <div class="input-group input-group-sm">
                                                    <input type="password" name="two_factor_password" required class="form-control" placeholder="Current password">
                                                    <div class="input-group-append">
                                                        <button type="submit" class="btn btn-outline-dark font-weight-semibold">Regenerate Backup Codes</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="col-md-6">
                                            <form method="POST" action="{{ route('my_account.2fa.disable') }}" onsubmit="return confirm('Disable Two-Factor Authentication on your account?');">
                                                @csrf
                                                <div class="input-group input-group-sm">
                                                    <input type="password" name="two_factor_password" required class="form-control" placeholder="Current password" {{ $staff2faEnforced ? 'disabled' : '' }}>
                                                    <div class="input-group-append">
                                                        <button type="submit" class="btn btn-outline-danger font-weight-semibold" {{ $staff2faEnforced ? 'disabled' : '' }}>Disable 2FA</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    (function () {
        const input = document.getElementById('profilePhotoInput');
        const formPreview = document.getElementById('formAvatarPreview');
        const cardPreview = document.getElementById('sidebarCardAvatarPreview');
        const fileNameLabel = document.getElementById('selectedPhotoName');

        if (input) {
            input.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;

                if (fileNameLabel) {
                    fileNameLabel.textContent = file.name;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    if (formPreview) formPreview.src = e.target.result;
                    if (cardPreview) cardPreview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            });
        }
        const profileForm = document.getElementById('profileUpdateForm');
        const profileAlert = document.getElementById('profileClientAlert');
        if (profileForm) {
            profileForm.addEventListener('submit', function (e) {
                const emailVal = (document.getElementById('email')?.value || '').trim();
                const phoneVal = (document.getElementById('phone')?.value || '').trim();
                const phone2Val = (document.getElementById('phone2')?.value || '').trim();
                const domain = (emailVal.split('@')[1] || '');
                const emailValid = /^[a-zA-Z0-9._%+\-]+@(?:[a-zA-Z0-9-]+\.)+[a-zA-Z]{2,10}$/.test(emailVal)
                    && !/^(gmail|yahoo|outlook|hotmail|icloud|protonmail)\.[a-z]{2,4}\.[a-z]{2,4}$/i.test(domain);

                const isPhoneValid = function (val) {
                    if (!val) return true;
                    const digits = val.replace(/\D/g, '');
                    return /^\+?[0-9][0-9\s\-()]{8,19}$/.test(val) && digits.length >= 10 && digits.length <= 15;
                };

                let err = '';
                if (!emailValid) {
                    err = 'Please enter a valid email address (e.g. name@gmail.com).';
                } else if (!isPhoneValid(phoneVal)) {
                    err = 'Mobile / WhatsApp Number must be 10 to 15 digits only (no letters allowed).';
                } else if (!isPhoneValid(phone2Val)) {
                    err = 'Alternate Phone must be 10 to 15 digits only (no letters allowed).';
                }

                if (err) {
                    e.preventDefault();
                    if (profileAlert) {
                        profileAlert.textContent = err;
                        profileAlert.classList.remove('d-none');
                        profileAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                } else if (profileAlert) {
                    profileAlert.classList.add('d-none');
                }
            });
        }
        const btnPrepareTotp = document.getElementById('btnPrepareTotp');
        const totpSetupBox = document.getElementById('totpSetupBox');
        const totpQrImg = document.getElementById('totpQrImg');
        const totpManualSecret = document.getElementById('totpManualSecret');
        if (btnPrepareTotp && totpSetupBox) {
            btnPrepareTotp.addEventListener('click', function () {
                btnPrepareTotp.disabled = true;
                fetch("{{ route('my_account.2fa.auth_prepare') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    btnPrepareTotp.disabled = false;
                    if (data && data.secret) {
                        if (totpQrImg) totpQrImg.src = data.qr_url;
                        if (totpManualSecret) totpManualSecret.textContent = data.secret;
                        totpSetupBox.classList.remove('d-none');
                    }
                })
                .catch(() => {
                    btnPrepareTotp.disabled = false;
                });
            });
        }
    })();
</script>
@endsection
