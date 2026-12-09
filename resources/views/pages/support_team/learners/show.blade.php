@extends('layouts.master')
@section('page_title', 'Learner 360° Profile — ' . $learner->name)

@section('content')

<div class="row">
    <!-- =========================================================================
         LEFT SIDEBAR: Student Profile Card & Stacked Actions
         ========================================================================= -->
    <div class="col-lg-4 col-md-12 mb-4">
        <div class="card shadow-sm" style="border-radius: 14px; overflow: hidden; border: 1px solid #E5E0D5;">
            
            <!-- Top Header with Back Link & Edit Button -->
            <div class="card-header d-flex justify-content-between align-items-center py-2 px-3 border-bottom" style="background: #FAF8F2;">
                <a href="{{ route('admin.learners.index') }}" class="text-muted font-weight-bold font-size-sm">
                    <i class="icon-arrow-left52 mr-1"></i> Back
                </a>
                <button type="button" class="btn btn-sm btn-outline-dark font-weight-bold" data-toggle="modal" data-target="#editProfileModal" style="border-radius: 6px; padding: 2px 10px; font-size: 12px;">
                    <i class="icon-pencil5 mr-1"></i> Edit
                </button>
            </div>

            <div class="card-body text-center p-4">
                <!-- Avatar with Status Indicator -->
                <div class="position-relative d-inline-block mb-3">
                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center font-weight-bold shadow-md mx-auto" 
                         style="width: 84px; height: 84px; background: #044E3B; font-size: 28px; border: 3px solid #D4AF37;">
                        {{ $learner->avatar_initials }}
                    </div>
                    @if($learner->is_active)
                        <span class="position-absolute rounded-circle bg-success border border-white" style="width: 18px; height: 18px; bottom: 4px; right: 4px;" title="Active"></span>
                    @else
                        <span class="position-absolute rounded-circle bg-secondary border border-white" style="width: 18px; height: 18px; bottom: 4px; right: 4px;" title="Deactivated"></span>
                    @endif
                </div>

                <!-- Full Name & Badges -->
                <h4 class="font-weight-bold text-dark mb-1">{{ $learner->name }}</h4>
                <div class="mb-3">
                    <span class="badge badge-light border text-dark font-weight-semibold mr-1">Student</span>
                    @if($learner->is_active)
                        <span class="badge badge-success">Active</span>
                    @else
                        <span class="badge badge-secondary">Deactivated</span>
                    @endif
                </div>

                <!-- Contact Info with Icons -->
                <div class="p-3 rounded text-left mb-4" style="background: #FAF9F5; border: 1px solid #E5E0D5; font-size: 13.5px;">
                    <div class="d-flex align-items-center mb-2">
                        <i class="icon-envelop text-muted mr-2" style="font-size: 16px;"></i>
                        <a href="mailto:{{ $learner->email }}" class="text-primary text-truncate">{{ $learner->email }}</a>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <i class="icon-phone text-muted mr-2" style="font-size: 16px;"></i>
                        <span class="text-dark">{{ $learner->phone ?: 'No phone added' }}</span>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <i class="icon-coins mr-2" style="color: #DFBA6B; font-size: 16px;"></i>
                        <span class="text-dark font-weight-bold">@include('partials.coin_icon', ['size' => 15]) {{ $learner->coins_balance ?? 0 }} Taqwa Coins</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="icon-calendar52 text-muted mr-2" style="font-size: 16px;"></i>
                        <small class="text-muted">Enrolled: {{ $learner->created_at->format('d M Y') }}</small>
                    </div>
                </div>

                <!-- Full-Width Stacked Action Buttons (Matching Requirements) -->
                <div class="d-flex flex-column" style="gap: 10px;">
                    <!-- 1. Deactivate / Activate Toggle -->
                    <form method="POST" action="{{ route('admin.learners.toggle_status', $learner->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-block {{ $learner->is_active ? 'btn-outline-warning text-dark font-weight-bold' : 'btn-success font-weight-bold' }}" style="border-radius: 8px; padding: 10px;">
                            <i class="{{ $learner->is_active ? 'icon-user-block' : 'icon-user-check' }} mr-1"></i>
                            {{ $learner->is_active ? 'Deactivate' : 'Activate Account' }}
                        </button>
                    </form>

                    <!-- 2. Change Password Modal Trigger -->
                    <button type="button" class="btn btn-outline-dark btn-block font-weight-bold" data-toggle="modal" data-target="#changePasswordModal" style="border-radius: 8px; padding: 10px;">
                        <i class="icon-key mr-1"></i> Change Password
                    </button>

                    <!-- 3. Devices Modal Trigger -->
                    <button type="button" class="btn btn-outline-info btn-block font-weight-bold" data-toggle="modal" data-target="#devicesModal" style="border-radius: 8px; padding: 10px;">
                        <i class="icon-screen3 mr-1"></i> Devices &amp; Sessions
                    </button>

                    <!-- 4. Delete with Confirmation -->
                    <button type="button" class="btn btn-outline-danger btn-block font-weight-bold" data-toggle="modal" data-target="#deleteLearnerModal" style="border-radius: 8px; padding: 10px;">
                        <i class="icon-trash mr-1"></i> Delete
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- =========================================================================
         RIGHT CONTENT: 4 Horizontal Tabs (Course, Digital Product, Payments, Referrals)
         ========================================================================= -->
    <div class="col-lg-8 col-md-12">
        <div class="card shadow-sm" style="border-radius: 14px; overflow: hidden; border: 1px solid #E5E0D5;">
            
            <!-- Navigation Tabs -->
            <div class="card-header p-0 bg-white border-bottom">
                <ul class="nav nav-tabs nav-tabs-bottom mb-0" style="border-bottom: none;">
                    <li class="nav-item">
                        <a href="#tabCourse" class="nav-link active font-weight-bold py-3 px-4" data-toggle="tab" style="font-size: 14px;">
                            <i class="icon-books mr-1 text-success"></i> Course
                            <span class="badge badge-success ml-1">{{ $enrolledCourses->count() }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tabDigital" class="nav-link font-weight-bold py-3 px-4" data-toggle="tab" style="font-size: 14px;">
                            <i class="icon-file-pdf mr-1 text-danger"></i> Digital Product
                            <span class="badge badge-light border ml-1">{{ $digitalProducts->count() }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tabPayments" class="nav-link font-weight-bold py-3 px-4" data-toggle="tab" style="font-size: 14px;">
                            <i class="icon-cash mr-1 text-warning"></i> Payments
                            <span class="badge badge-light border ml-1">{{ $payments->count() }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tabReferrals" class="nav-link font-weight-bold py-3 px-4" data-toggle="tab" style="font-size: 14px;">
                            <i class="icon-share3 mr-1 text-info"></i> Referrals
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Tab Content -->
            <div class="card-body p-4">
                <div class="tab-content">
                    
                    <!-- =========================================================
                         TAB 1: COURSE (Default Active)
                         ========================================================= -->
                    <div class="tab-pane fade show active" id="tabCourse">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="font-weight-bold text-dark mb-0">
                                Enrolled Courses <span class="badge badge-pill badge-success ml-1">{{ $enrolledCourses->count() }}</span>
                            </h6>
                            <button type="button" class="btn btn-sm btn-gold font-weight-bold" data-toggle="modal" data-target="#assignCourseModal">
                                <i class="icon-plus3 mr-1"></i> + Assign Course
                            </button>
                        </div>

                        @if($enrolledCourses->count() > 0)
                            <div class="row">
                                @foreach($enrolledCourses as $enrollment)
                                @php $course = $enrollment->my_class; @endphp
                                @if($course)
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100 border shadow-none" style="border-radius: 10px; overflow: hidden; background: #FAF9F5;">
                                        <div style="height: 120px; background: #063D2E; position: relative;">
                                            @php
                                                $bannerSlug = \Illuminate\Support\Str::slug($course->name);
                                                $bannerFile = 'assets/images/courses/' . $bannerSlug . '.jpg';
                                                $resolvedBanner = file_exists(public_path($bannerFile)) ? $bannerFile : 'assets/images/courses/seerat-un-nabi.jpg';
                                            @endphp
                                            <img src="{{ asset($course->banner_image ?: $resolvedBanner) }}" onerror="this.src='{{ asset('assets/images/courses/seerat-un-nabi.jpg') }}'" alt="{{ $course->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                            <span class="badge badge-success position-absolute" style="top: 10px; right: 10px;">Active</span>
                                        </div>
                                        <div class="card-body p-3">
                                            <h6 class="font-weight-bold text-dark mb-1 text-truncate" title="{{ $course->name }}">
                                                {{ $course->name }}
                                            </h6>
                                            <small class="text-muted d-block mb-2">
                                                Enrolled: {{ $enrollment->created_at->format('d M Y') }} &middot; ₹{{ number_format($enrollment->amount_paid, 0) }}
                                            </small>

                                            <!-- Progress Bar -->
                                            <div class="d-flex justify-content-between align-items-center font-size-xs mb-1">
                                                <span class="text-muted">Academic Progress</span>
                                                <span class="font-weight-bold text-success">65%</span>
                                            </div>
                                            <div class="progress" style="height: 6px; border-radius: 4px;">
                                                <div class="progress-bar bg-success" style="width: 65%;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                @endforeach
                            </div>
                        @else
                            <!-- Empty State (Matching Reference Design: "No Products Enrolled") -->
                            <div class="text-center py-5">
                                <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="mb-3">
                                    <rect x="14" y="10" width="36" height="48" rx="4" fill="#EDE9FE" stroke="#A78BFA" stroke-width="2"/>
                                    <path d="M22 6H42V14H22V6Z" rx="2" fill="#6366F1" stroke="#4F46E5" stroke-width="2"/>
                                    <circle cx="32" cy="10" r="2" fill="#FFFFFF"/>
                                    <line x1="20" y1="22" x2="44" y2="22" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                                    <line x1="20" y1="30" x2="44" y2="30" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                                    <line x1="20" y1="38" x2="36" y2="38" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                                </svg>
                                <h5 class="font-weight-bold text-dark mb-1">No Products Enrolled</h5>
                                <p class="text-muted font-size-sm mb-3">There is no Products Enrolled to show you right now.</p>
                                <button type="button" class="btn btn-sm btn-gold font-weight-bold" data-toggle="modal" data-target="#assignCourseModal">
                                    <i class="icon-plus3 mr-1"></i> Enroll in First Course
                                </button>
                            </div>
                        @endif
                    </div>

                    <!-- =========================================================
                         TAB 2: DIGITAL PRODUCT
                         ========================================================= -->
                    <div class="tab-pane fade" id="tabDigital">
                        <h6 class="font-weight-bold text-dark mb-3">Purchased Digital Study Materials ({{ $digitalProducts->count() }})</h6>
                        @if($digitalProducts->count() > 0)
                            <div class="list-group">
                                @foreach($digitalProducts as $prod)
                                <div class="list-group-item d-flex justify-content-between align-items-center p-3 border rounded mb-2">
                                    <div class="d-flex align-items-center">
                                        <div class="mr-3 p-2 rounded bg-light border text-primary">
                                            <i class="icon-bag icon-2x"></i>
                                        </div>
                                        <div>
                                            <strong class="d-block text-dark">{{ $prod->title }}</strong>
                                            <small class="text-muted">{{ $prod->size }} &middot; Unlocked on {{ $prod->purchased_at }} &middot; {{ $prod->coins_spent ?? 0 }} Coins</small>
                                        </div>
                                    </div>
                                    <span class="badge badge-success px-3 py-2">Unlocked ✓</span>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-4 text-center rounded bg-light border">
                                <i class="icon-bag icon-2x text-muted mb-2"></i>
                                <p class="text-muted mb-0 font-size-sm">No digital products unlocked yet by this learner.</p>
                            </div>
                        @endif
                    </div>

                    <!-- =========================================================
                         TAB 3: PAYMENTS
                         ========================================================= -->
                    <div class="tab-pane fade" id="tabPayments">
                        <h6 class="font-weight-bold text-dark mb-3">Tuition &amp; Fee Transactions</h6>
                        @if($payments->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm table-striped">
                                    <thead>
                                        <tr class="font-size-xs text-uppercase">
                                            <th>Receipt No</th>
                                            <th>Amount</th>
                                            <th>Paid</th>
                                            <th>Balance</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($payments as $p)
                                        <tr>
                                            <td><span class="font-weight-bold text-primary">{{ $p->ref_no }}</span></td>
                                            <td>₹{{ number_format($p->amt_paid, 0) }}</td>
                                            <td><span class="badge badge-success">₹{{ number_format($p->amt_paid, 0) }}</span></td>
                                            <td>₹{{ number_format($p->balance, 0) }}</td>
                                            <td>{{ $p->created_at->format('d/m/Y') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="p-4 text-center rounded bg-light border">
                                <i class="icon-cash icon-2x text-muted mb-2"></i>
                                <p class="text-muted mb-0 font-size-sm">No payment records found for this student.</p>
                            </div>
                        @endif
                    </div>

                    <!-- =========================================================
                         TAB 4: REFERRALS
                         ========================================================= -->
                    <div class="tab-pane fade" id="tabReferrals">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="p-3 rounded border" style="background: #F0FBF7; border-color: #A7F3D0 !important;">
                                    <small class="text-muted font-weight-bold text-uppercase d-block">Referral Code</small>
                                    <h4 class="font-weight-bold mb-0 text-success font-family-monospace">{{ $referralCode }}</h4>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded border" style="background: #FAF8F2; border-color: #DFBA6B !important;">
                                    <small class="text-muted font-weight-bold text-uppercase d-block">Taqwa Coins Earned</small>
                                    <h4 class="font-weight-bold mb-0 text-warning">@include('partials.coin_icon', ['size' => 20]) {{ $referralCoins }} Coins</h4>
                                </div>
                            </div>
                        </div>

                        <h6 class="font-weight-bold text-dark mb-2">Referred Learners ({{ $referredCount }})</h6>
                        <p class="text-muted font-size-sm">When new students register using this referral code, both students receive +50 Taqwa Coins automatically.</p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- =========================================================================
     MODAL: Edit Learner
     ========================================================================= -->
<div class="modal fade" id="editProfileModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
            <form method="POST" action="{{ route('admin.learners.update', $learner->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-header py-3" style="background: #044E3B; color: #FFFFFF;">
                    <h6 class="modal-title font-weight-bold text-white"><i class="icon-pencil5 mr-1"></i> Edit Learner Details</h6>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label class="font-weight-bold small">Full Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $learner->name }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-bold small">Email Address</label>
                        <input type="email" name="email" class="form-control" value="{{ $learner->email }}" required>
                    </div>
                    <div class="form-group mb-0">
                        <label class="font-weight-bold small">Phone Number</label>
                        <input type="tel" name="phone" class="form-control" value="{{ $learner->phone }}">
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-success font-weight-bold">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =========================================================================
     MODAL: Change Password
     ========================================================================= -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
            <form method="POST" action="{{ route('admin.learners.change_password', $learner->id) }}">
                @csrf
                <div class="modal-header py-3" style="background: #044E3B; color: #FFFFFF;">
                    <h6 class="modal-title font-weight-bold text-white"><i class="icon-key mr-1"></i> Reset Password for {{ $learner->name }}</h6>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label class="font-weight-bold small">New Password *</label>
                        <input type="password" name="password" class="form-control" required minlength="6" placeholder="Min 6 characters">
                    </div>
                    <div class="form-group mb-0">
                        <label class="font-weight-bold small">Confirm Password *</label>
                        <input type="password" name="password_confirmation" class="form-control" required minlength="6" placeholder="Repeat new password">
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-success font-weight-bold">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =========================================================================
     MODAL: Devices & Active Sessions
     ========================================================================= -->
<div class="modal fade" id="devicesModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header py-3" style="background: #044E3B; color: #FFFFFF;">
                <h6 class="modal-title font-weight-bold text-white"><i class="icon-screen3 mr-1"></i> Active Login Sessions</h6>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body p-4">
                <div class="list-group">
                    <div class="list-group-item d-flex justify-content-between align-items-center p-3 border rounded mb-2">
                        <div class="d-flex align-items-center">
                            <i class="icon-mobile2 icon-2x text-success mr-3"></i>
                            <div>
                                <strong class="d-block text-dark">Android Mobile (PWA)</strong>
                                <small class="text-muted">Chrome Mobile &middot; Last active 10 mins ago</small>
                            </div>
                        </div>
                        <span class="badge badge-success">Current</span>
                    </div>

                    <div class="list-group-item d-flex justify-content-between align-items-center p-3 border rounded">
                        <div class="d-flex align-items-center">
                            <i class="icon-display icon-2x text-muted mr-3"></i>
                            <div>
                                <strong class="d-block text-dark">Windows Desktop (Edge)</strong>
                                <small class="text-muted">IP: 103.212.x.x &middot; 2 days ago</small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="alert('Session revoked.')">Revoke</button>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================================
     MODAL: Assign Course
     ========================================================================= -->
<div class="modal fade" id="assignCourseModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
            <form method="POST" action="{{ route('admin.learners.assign_course', $learner->id) }}">
                @csrf
                <div class="modal-header py-3" style="background: #044E3B; color: #FFFFFF;">
                    <h6 class="modal-title font-weight-bold text-white"><i class="icon-plus3 mr-1"></i> Assign Course to {{ $learner->name }}</h6>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-4">
                    <div class="form-group mb-0">
                        <label class="font-weight-bold small">Select Course / Program *</label>
                        <select name="my_class_id" class="form-control" required>
                            @foreach($availableCourses as $course)
                                <option value="{{ $course->id }}">{{ $course->name }} (₹{{ number_format($course->selling_price, 0) }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-success font-weight-bold">Assign &amp; Enroll</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =========================================================================
     MODAL: Delete Learner Confirmation
     ========================================================================= -->
<div class="modal fade" id="deleteLearnerModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
            <form method="POST" action="{{ route('admin.learners.destroy', $learner->id) }}">
                @csrf
                @method('DELETE')
                <div class="modal-header py-3 bg-danger text-white">
                    <h6 class="modal-title font-weight-bold text-white"><i class="icon-warning mr-1"></i> Delete Learner Account</h6>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-4 text-center">
                    <i class="icon-trash icon-3x text-danger mb-3"></i>
                    <h5 class="font-weight-bold text-dark mb-1">Are you absolutely sure?</h5>
                    <p class="text-muted font-size-sm mb-0">
                        This action will permanently delete <strong>{{ $learner->name }}</strong>, along with their course enrollments, attendance, and exam marks.
                    </p>
                </div>
                <div class="modal-footer bg-light py-2 justify-content-between">
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-danger font-weight-bold">Yes, Delete Learner</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
