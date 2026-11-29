<!-- Quick Student Sign Up / Login Modal for Direct Course Purchase (Matching Image 5) -->
<div class="modal fade" id="quickAuthModal" tabindex="-1" role="dialog" aria-labelledby="quickAuthModalLabel" aria-hidden="true" style="z-index: 1055;">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 440px;">
        <div class="modal-content shadow-24" style="border-radius: 16px; border: 1.5px solid rgba(201, 163, 90, 0.4); overflow: hidden; background: #FFFFFF;">
            
            <!-- Modal Header -->
            <div class="modal-header border-bottom py-3 px-4 d-flex justify-content-between align-items-center" style="background: #FAF8F2;">
                <div>
                    <h5 class="modal-title font-weight-bold mb-0" id="quickAuthModalLabel" style="color: #063D2E; font-size: 1.2rem;">
                        Student Sign Up
                    </h5>
                    <small id="quickAuthSubtitle" class="text-muted d-block mt-0" style="font-size: 11px;">
                        Create account to continue enrollment
                    </small>
                </div>
                <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close" style="font-size: 24px; outline: none; border: none; background: transparent; cursor: pointer; padding: 0;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Target Course Context Ribbon -->
            <div id="quickAuthCourseRibbon" class="px-4 py-2 border-bottom d-flex align-items-center justify-content-between" style="background: #F0FBF7; font-size: 12.5px;">
                <span style="color: #063D2E; font-weight: 600;">
                    <span style="font-size: 14px;">📖</span> Enrolling: <b id="quickCourseName">Course</b>
                </span>
                <span id="quickCoursePrice" class="badge text-white px-2 py-1" style="background: #28a745; font-size: 11.5px; border-radius: 6px;">
                    ₹99
                </span>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4">
                
                <!-- Alert Box -->
                <div id="quickAuthAlert" class="alert d-none py-2 px-3 mb-3 small" style="border-radius: 8px;"></div>

                <!-- SIGN UP FORM (Default) -->
                <form id="quickSignUpForm" onsubmit="event.preventDefault(); submitQuickAuth('signup');">
                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-dark mb-1" style="font-size: 13px;">Name</label>
                        <input type="text" id="quickSignName" class="form-control" placeholder="Enter you name" required style="border-radius: 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0; font-size: 13.5px;">
                    </div>

                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-dark mb-1" style="font-size: 13px;">Email</label>
                        <input type="email" id="quickSignEmail" class="form-control" placeholder="Enter you email" required style="border-radius: 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0; font-size: 13.5px;">
                    </div>

                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-dark mb-1" style="font-size: 13px;">Phone Number</label>
                        <input type="tel" id="quickSignPhone" class="form-control" placeholder="Enter your phone number" style="border-radius: 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0; font-size: 13.5px;">
                    </div>

                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-dark mb-1" style="font-size: 13px;">Password</label>
                        <input type="password" id="quickSignPassword" class="form-control" placeholder="Enter password (min 6 characters)" required minlength="6" style="border-radius: 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0; font-size: 13.5px;">
                    </div>

                    <button type="submit" id="btnQuickSignUp" class="btn btn-block text-white font-weight-bold py-2 shadow-sm" style="background: #28a745; border-radius: 8px; font-size: 14px; transition: all 0.2s;">
                        <span id="btnQuickSignText">Sign Up &amp; Buy Now →</span>
                        <span id="btnQuickSignSpinner" class="d-none"><i class="fas fa-spinner fa-spin mr-1"></i> Processing...</span>
                    </button>

                    <div class="text-center mt-3 pt-2 border-top">
                        <span class="small text-muted">Already have an account? </span>
                        <a href="javascript:void(0)" onclick="toggleQuickAuthMode('login')" class="small font-weight-bold text-success" style="color: #28a745 !important;">
                            Login
                        </a>
                    </div>
                </form>

                <!-- LOGIN FORM (Switchable) -->
                <form id="quickLoginForm" class="d-none" onsubmit="event.preventDefault(); submitQuickAuth('login');">
                    <div class="form-group mb-2">
                        <label class="small font-weight-bold text-muted mb-1">Email or Username</label>
                        <input type="text" id="quickLoginIdentity" class="form-control" placeholder="Enter your email or username" required style="border-radius: 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0; font-size: 13.5px;">
                    </div>

                    <div class="form-group mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="small font-weight-bold text-muted mb-0">Password</label>
                            <a href="{{ route('password.request') }}" target="_blank" class="small text-muted" style="font-size: 11px;">Forgot?</a>
                        </div>
                        <input type="password" id="quickLoginPassword" class="form-control" placeholder="Enter your password" required style="border-radius: 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0; font-size: 13.5px;">
                    </div>

                    <button type="submit" id="btnQuickLogin" class="btn btn-block text-white font-weight-bold py-2 shadow-sm" style="background: #28a745; border-radius: 8px; font-size: 14px; transition: all 0.2s;">
                        <span id="btnQuickLoginText">Login &amp; Buy Now →</span>
                        <span id="btnQuickLoginSpinner" class="d-none"><i class="fas fa-spinner fa-spin mr-1"></i> Signing In...</span>
                    </button>

                    <div class="text-center mt-3 pt-2 border-top">
                        <span class="small text-muted">Don't have an account? </span>
                        <a href="javascript:void(0)" onclick="toggleQuickAuthMode('signup')" class="small font-weight-bold text-success" style="color: #28a745 !important;">
                            Sign Up
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script>
    let activeQuickCourseSlug = '';

    function openQuickAuthModal(slug, name, price) {
        activeQuickCourseSlug = slug;
        document.getElementById('quickCourseName').textContent = name || 'Course';
        const priceNum = parseFloat(price || 0);
        document.getElementById('quickCoursePrice').textContent = priceNum === 0 ? 'FREE' : '₹' + priceNum;
        
        toggleQuickAuthMode('signup');
        hideQuickAuthAlert();
        
        if (typeof $ !== 'undefined' && $('#quickAuthModal').modal) {
            $('#quickAuthModal').modal('show');
        } else {
            // Fallback: direct redirect with return_to
            window.location.href = "{{ route('login') }}?return_to=" + encodeURIComponent('/enrollments/checkout/' + slug);
        }
    }

    function toggleQuickAuthMode(mode) {
        hideQuickAuthAlert();
        const signupForm = document.getElementById('quickSignUpForm');
        const loginForm = document.getElementById('quickLoginForm');
        const modalTitle = document.getElementById('quickAuthModalLabel');
        const modalSubtitle = document.getElementById('quickAuthSubtitle');

        if (mode === 'login') {
            signupForm.classList.add('d-none');
            loginForm.classList.remove('d-none');
            modalTitle.textContent = 'Student Login';
            modalSubtitle.textContent = 'Sign in to continue to payment';
        } else {
            loginForm.classList.add('d-none');
            signupForm.classList.remove('d-none');
            modalTitle.textContent = 'Student Sign Up';
            modalSubtitle.textContent = 'Create your account to continue enrollment';
        }
    }

    function showQuickAuthAlert(msg, isSuccess = false) {
        const al = document.getElementById('quickAuthAlert');
        al.className = 'alert ' + (isSuccess ? 'alert-success' : 'alert-danger');
        al.textContent = msg;
        al.classList.remove('d-none');
    }

    function hideQuickAuthAlert() {
        document.getElementById('quickAuthAlert').classList.add('d-none');
    }

    function submitQuickAuth(action) {
        hideQuickAuthAlert();
        const payload = {
            action: action,
            course_slug: activeQuickCourseSlug,
            _token: '{{ csrf_token() }}'
        };

        let btn, btnText, btnSpinner;

        if (action === 'login') {
            payload.identity = document.getElementById('quickLoginIdentity').value.trim();
            payload.password = document.getElementById('quickLoginPassword').value;
            btn = document.getElementById('btnQuickLogin');
            btnText = document.getElementById('btnQuickLoginText');
            btnSpinner = document.getElementById('btnQuickLoginSpinner');
        } else {
            payload.name = document.getElementById('quickSignName').value.trim();
            payload.email = document.getElementById('quickSignEmail').value.trim();
            payload.phone = document.getElementById('quickSignPhone').value.trim();
            payload.password = document.getElementById('quickSignPassword').value;
            btn = document.getElementById('btnQuickSignUp');
            btnText = document.getElementById('btnQuickSignText');
            btnSpinner = document.getElementById('btnQuickSignSpinner');
        }

        btn.disabled = true;
        btnText.classList.add('d-none');
        btnSpinner.classList.remove('d-none');

        fetch("{{ route('auth.quick_enroll') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(({ status, body }) => {
            if (status === 200 && body.success) {
                showQuickAuthAlert(body.message, true);
                window.location.href = body.redirect_url;
            } else {
                btn.disabled = false;
                btnText.classList.remove('d-none');
                btnSpinner.classList.add('d-none');
                showQuickAuthAlert(body.message || 'Authentication failed. Please verify your details.');
            }
        })
        .catch(err => {
            btn.disabled = false;
            btnText.classList.remove('d-none');
            btnSpinner.classList.add('d-none');
            showQuickAuthAlert('Network error. Please try again.');
        });
    }
</script>
