<!-- Quick Student Sign Up / Login Modal for Direct Course Purchase (Matching Image 5) -->
<style>
/* Bulletproof Scoped Modal Styling */
#quickAuthModal {
    display: none !important;
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    background: rgba(6, 61, 46, 0.72) !important;
    backdrop-filter: blur(6px) !important;
    -webkit-backdrop-filter: blur(6px) !important;
    z-index: 999999 !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    padding: 20px 14px !important;
    box-sizing: border-box !important;
    pointer-events: auto !important;
}

#quickAuthModal.show,
#quickAuthModal.is-open {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

#quickAuthModal .modal-dialog {
    width: 100% !important;
    max-width: 440px !important;
    margin: auto !important;
    position: relative !important;
    pointer-events: auto !important;
    animation: quickModalFadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
}

@keyframes quickModalFadeIn {
    from { opacity: 0; transform: translateY(-16px) scale(0.97); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

#quickAuthModal .modal-content {
    border-radius: 16px !important;
    border: 1.5px solid rgba(201, 163, 90, 0.45) !important;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35) !important;
    overflow: hidden !important;
    background: #FFFFFF !important;
}

#quickAuthModal .d-none {
    display: none !important;
}

#quickAuthModal input.form-control:focus {
    border-color: #063D2E !important;
    box-shadow: 0 0 0 3px rgba(6, 61, 46, 0.16) !important;
    outline: none !important;
}
#quickAuthModal .row {
    display: flex;
    flex-wrap: wrap;
    margin-left: -6px;
    margin-right: -6px;
}
#quickAuthModal .col-md-6 {
    width: 100%;
    padding-left: 6px;
    padding-right: 6px;
    box-sizing: border-box;
}
@media (min-width: 576px) {
    #quickAuthModal .col-md-6 {
        flex: 0 0 50%;
        max-width: 50%;
    }
}
/* Scoped fallbacks when rendered on storefront index without Bootstrap CSS */
#quickAuthModal .modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 24px;
    border-bottom: 1px solid #E5E7EB;
}
#quickAuthModal .modal-body {
    padding: 20px 24px;
}
#quickAuthModal .form-group {
    margin-bottom: 14px;
}
#quickAuthModal .form-group label {
    display: block;
    margin-bottom: 5px;
    color: #1F2937;
}
#quickAuthModal input.form-control {
    display: block;
    width: 100%;
    box-sizing: border-box;
    background: #FFFFFF;
}
#quickAuthModal .btn-block {
    display: block;
    width: 100%;
    border: none;
    cursor: pointer;
    padding: 10px 16px;
}
#quickAuthModal .text-center { text-align: center; }
#quickAuthModal .mt-3 { margin-top: 14px; }
#quickAuthModal .pt-2 { padding-top: 10px; }
#quickAuthModal .border-top { border-top: 1px solid #E5E7EB; }
#quickAuthModal .border-bottom { border-bottom: 1px solid #E5E7EB; }
#quickAuthModal .px-4 { padding-left: 24px; padding-right: 24px; }
#quickAuthModal .py-2 { padding-top: 8px; padding-bottom: 8px; }
#quickAuthModal .d-flex { display: flex; }
#quickAuthModal .align-items-center { align-items: center; }
#quickAuthModal .justify-content-between { justify-content: space-between; }
#quickAuthModal .alert { padding: 10px 14px; border-radius: 8px; margin-bottom: 12px; font-size: 13px; }
#quickAuthModal .alert-danger { background: #FEE2E2; color: #991B1B; }
#quickAuthModal .alert-success { background: #DCFCE7; color: #166534; }
</style>

<div class="modal fade" id="quickAuthModal" tabindex="-1" role="dialog" aria-labelledby="quickAuthModalLabel" aria-hidden="true" style="display: none !important;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            
            <!-- Modal Header -->
            <div class="modal-header border-bottom py-3 px-4 d-flex justify-content-between align-items-center" style="background: #FAF8F2;">
                <div>
                    <h5 class="modal-title font-weight-bold mb-0" id="quickAuthModalLabel" style="color: #063D2E; font-size: 1.25rem; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                        Student Sign Up
                    </h5>
                    <small id="quickAuthSubtitle" class="text-muted d-none" style="font-size: 11px;">
                        Create account to continue enrollment
                    </small>
                </div>
                <button type="button" class="close text-muted" onclick="closeQuickAuthModal()" aria-label="Close" style="font-size: 26px; line-height: 1; outline: none; border: none; background: transparent; cursor: pointer; padding: 0; color: #4A5568;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Target Course Context Ribbon (Only shown when enrolling in course) -->
            <div id="quickAuthCourseRibbon" class="px-4 py-2 border-bottom d-none align-items-center justify-content-between" style="background: #F0F6F3; font-size: 12.5px;">
                <span style="color: #063D2E; font-weight: 600;">
                    Enrolling: <b id="quickCourseName">Course</b>
                </span>
                <span id="quickCoursePrice" class="badge text-white px-2 py-1" style="background: #063D2E; font-size: 11.5px; border-radius: 6px;">
                    ₹99
                </span>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4">

                <!-- Welcome Bonus Ribbon (Unified with /register) -->
                <div id="quickWelcomeRibbon" class="p-2 mb-3 text-center" style="background: #FAF8F2; border: 1.5px solid #C9A35A; border-radius: 10px;">
                    <span style="font-size: 12.5px; font-weight: 700; color: #063D2E;">
                        @include('partials.coin_icon', ['size' => 14]) +50 Welcome Taqwa Coins
                    </span>
                    <div class="small text-muted" style="font-size: 11px; color: #5F7369;">Credited to your wallet instantly upon registration</div>
                </div>
                
                <!-- Alert Box -->
                <div id="quickAuthAlert" class="alert d-none py-2 px-3 mb-3 small" style="border-radius: 8px;"></div>

                <!-- SIGN UP FORM (Unified with /register fields & Royal Emerald theme) -->
                <form id="quickSignUpForm" onsubmit="event.preventDefault(); submitQuickAuth('signup');">
                    <div class="form-group mb-2">
                        <label class="small font-weight-bold text-dark mb-1" style="font-size: 12.5px;">Full Legal / Academic Name <span style="color:#DC2626;">*</span></label>
                        <input type="text" id="quickSignName" class="form-control" placeholder="e.g. Syed Asif" required minlength="2" maxlength="100" style="border-radius: 8px; padding: 9px 12px; border: 1.5px solid #CBD5E0; font-size: 13.5px;">
                    </div>

                    <div class="form-group mb-2">
                        <label class="small font-weight-bold text-dark mb-1" style="font-size: 12.5px;">Your Email Address <span style="color:#DC2626;">*</span></label>
                        <input type="email" id="quickSignEmail" class="form-control" placeholder="student@gmail.com" required maxlength="255" style="border-radius: 8px; padding: 9px 12px; border: 1.5px solid #CBD5E0; font-size: 13.5px;">
                    </div>

                    <div class="form-group mb-2">
                        <label class="small font-weight-bold text-dark mb-1" style="font-size: 12.5px;">WhatsApp / Phone Number <span style="color:#DC2626;">*</span></label>
                        <input type="tel" id="quickSignPhone" class="form-control" placeholder="+91 90769 99639" required inputmode="tel" maxlength="18" oninput="this.value=this.value.replace(/[^0-9+\s\-()]/g,'')" style="border-radius: 8px; padding: 9px 12px; border: 1.5px solid #CBD5E0; font-size: 13.5px;">
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label class="small font-weight-bold text-dark mb-1" style="font-size: 12.5px;">Choose Password <span style="color:#DC2626;">*</span></label>
                            <input type="password" id="quickSignPassword" class="form-control" placeholder="Min 6 characters" required minlength="6" style="border-radius: 8px; padding: 9px 12px; border: 1.5px solid #CBD5E0; font-size: 13.5px;">
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label class="small font-weight-bold text-dark mb-1" style="font-size: 12.5px;">Confirm Password <span style="color:#DC2626;">*</span></label>
                            <input type="password" id="quickSignPasswordConfirm" class="form-control" placeholder="Repeat password" required minlength="6" style="border-radius: 8px; padding: 9px 12px; border: 1.5px solid #CBD5E0; font-size: 13.5px;">
                        </div>
                    </div>

                    <button type="submit" id="btnQuickSignUp" class="btn btn-block text-white font-weight-bold py-2 shadow-sm" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border: 1.5px solid #C9A35A; border-radius: 8px; font-size: 14px; transition: all 0.2s;">
                        <span id="btnQuickSignText">Create Student Account &rarr;</span>
                        <span id="btnQuickSignSpinner" class="d-none"><i class="fas fa-spinner fa-spin mr-1"></i> Processing...</span>
                    </button>

                    <div class="text-center mt-3 pt-2 border-top">
                        <span class="small text-muted">Already have an account? </span>
                        <a href="javascript:void(0)" onclick="toggleQuickAuthMode('login')" class="small font-weight-bold" style="color: #063D2E !important; font-weight: 700;">
                            Login
                        </a>
                    </div>
                </form>

                <!-- LOGIN FORM (Switchable) -->
                <form id="quickLoginForm" class="d-none" onsubmit="event.preventDefault(); submitQuickAuth('login');" style="display: none;">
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

                    <button type="submit" id="btnQuickLogin" class="btn btn-block text-white font-weight-bold py-2 shadow-sm" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border: 1.5px solid #C9A35A; border-radius: 8px; font-size: 14px; transition: all 0.2s;">
                        <span id="btnQuickLoginText">Login</span>
                        <span id="btnQuickLoginSpinner" class="d-none"><i class="fas fa-spinner fa-spin mr-1"></i> Signing In...</span>
                    </button>

                    <div class="text-center mt-3 pt-2 border-top">
                        <span class="small text-muted">Don't have an account? </span>
                        <a href="javascript:void(0)" onclick="toggleQuickAuthMode('signup')" class="small font-weight-bold" style="color: #063D2E !important; font-weight: 700;">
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
        activeQuickCourseSlug = slug || '';
        const modal = document.getElementById('quickAuthModal');
        const ribbon = document.getElementById('quickAuthCourseRibbon');
        const subtitle = document.getElementById('quickAuthSubtitle');
        const signBtn = document.getElementById('btnQuickSignText');
        const loginBtn = document.getElementById('btnQuickLoginText');

        if (slug && name) {
            if (ribbon) {
                ribbon.classList.remove('d-none');
                ribbon.style.display = 'flex';
            }
            document.getElementById('quickCourseName').textContent = name;
            const priceNum = parseFloat(price || 0);
            document.getElementById('quickCoursePrice').textContent = priceNum === 0 ? 'FREE' : '₹' + priceNum;
            if (signBtn) signBtn.textContent = 'Sign Up & Buy Now →';
            if (loginBtn) loginBtn.textContent = 'Login & Buy Now →';
            if (subtitle) { 
                subtitle.textContent = 'Create account to continue enrollment'; 
                subtitle.classList.remove('d-none');
                subtitle.style.display = 'block';
            }
        } else {
            if (ribbon) {
                ribbon.classList.add('d-none');
                ribbon.style.display = 'none';
            }
            if (signBtn) signBtn.textContent = 'Sign Up';
            if (loginBtn) loginBtn.textContent = 'Login';
            if (subtitle) {
                subtitle.classList.add('d-none');
                subtitle.style.display = 'none';
            }
        }
        
        toggleQuickAuthMode('signup');
        hideQuickAuthAlert();

        if (modal) {
            modal.classList.add('show', 'is-open');
            modal.setAttribute('aria-hidden', 'false');
            modal.style.setProperty('display', 'flex', 'important');
            document.body.classList.add('modal-open');
        }
    }

    function closeQuickAuthModal() {
        const modal = document.getElementById('quickAuthModal');
        if (modal) {
            modal.classList.remove('show', 'is-open');
            modal.setAttribute('aria-hidden', 'true');
            modal.style.setProperty('display', 'none', 'important');
        }
        document.body.classList.remove('modal-open');
    }

    function toggleQuickAuthMode(mode) {
        hideQuickAuthAlert();
        const signupForm = document.getElementById('quickSignUpForm');
        const loginForm = document.getElementById('quickLoginForm');
        const modalTitle = document.getElementById('quickAuthModalLabel');
        const modalSubtitle = document.getElementById('quickAuthSubtitle');

        if (mode === 'login') {
            signupForm.classList.add('d-none');
            signupForm.style.display = 'none';

            loginForm.classList.remove('d-none');
            loginForm.style.display = 'block';

            modalTitle.textContent = 'Student Login';
            if (activeQuickCourseSlug && modalSubtitle) {
                modalSubtitle.textContent = 'Sign in to continue to payment';
                modalSubtitle.classList.remove('d-none');
                modalSubtitle.style.display = 'block';
            } else if (modalSubtitle) {
                modalSubtitle.classList.add('d-none');
                modalSubtitle.style.display = 'none';
            }
        } else {
            loginForm.classList.add('d-none');
            loginForm.style.display = 'none';

            signupForm.classList.remove('d-none');
            signupForm.style.display = 'block';

            modalTitle.textContent = 'Student Sign Up';
            if (activeQuickCourseSlug && modalSubtitle) {
                modalSubtitle.textContent = 'Create account to continue enrollment';
                modalSubtitle.classList.remove('d-none');
                modalSubtitle.style.display = 'block';
            } else if (modalSubtitle) {
                modalSubtitle.classList.add('d-none');
                modalSubtitle.style.display = 'none';
            }
        }
    }

    function showQuickAuthAlert(msg, isSuccess = false) {
        const al = document.getElementById('quickAuthAlert');
        if (!al) return;
        al.className = 'alert ' + (isSuccess ? 'alert-success' : 'alert-danger');
        al.textContent = msg;
        al.classList.remove('d-none');
        al.style.display = 'block';
    }

    function hideQuickAuthAlert() {
        const al = document.getElementById('quickAuthAlert');
        if (!al) return;
        al.classList.add('d-none');
        al.style.display = 'none';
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
            const nameVal = document.getElementById('quickSignName').value.trim();
            const emailVal = document.getElementById('quickSignEmail').value.trim();
            const phoneVal = document.getElementById('quickSignPhone').value.trim();
            const passVal = document.getElementById('quickSignPassword').value;
            const confirmVal = document.getElementById('quickSignPasswordConfirm').value;

            const digitsOnly = phoneVal.replace(/\D/g, '');
            const emailOk = /^[a-zA-Z0-9._%+\-]+@(?:[a-zA-Z0-9-]+\.)+[a-zA-Z]{2,10}$/.test(emailVal)
                && !/^(gmail|yahoo|outlook|hotmail|icloud|protonmail)\.[a-z]{2,4}\.[a-z]{2,4}$/i.test((emailVal.split('@')[1] || ''));

            if (nameVal.length < 2) {
                showQuickAuthAlert('Please enter your full name (at least 2 characters).');
                return;
            }
            if (!emailOk) {
                showQuickAuthAlert('Please enter a valid email address (e.g. name@gmail.com).');
                return;
            }
            if (!/^\+?[0-9][0-9\s\-()]{8,19}$/.test(phoneVal) || digitsOnly.length < 10 || digitsOnly.length > 15) {
                showQuickAuthAlert('Please enter a valid 10 to 15 digit phone number (digits only, optional + code).');
                return;
            }
            if (passVal.length < 6) {
                showQuickAuthAlert('Password must be at least 6 characters.');
                return;
            }
            if (passVal !== confirmVal) {
                showQuickAuthAlert('Password and Confirm Password do not match.');
                return;
            }

            payload.name = nameVal;
            payload.email = emailVal;
            payload.phone = phoneVal;
            payload.password = passVal;
            payload.password_confirmation = confirmVal;
            btn = document.getElementById('btnQuickSignUp');
            btnText = document.getElementById('btnQuickSignText');
            btnSpinner = document.getElementById('btnQuickSignSpinner');
        }

        btn.disabled = true;
        btnText.classList.add('d-none');
        btnText.style.display = 'none';
        btnSpinner.classList.remove('d-none');
        btnSpinner.style.display = 'inline-block';

        fetch("{{ route('auth.quick_enroll') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.text().then(text => {
            let data = {};
            try {
                data = text ? JSON.parse(text) : {};
            } catch (e) {
                data = {};
            }
            return { status: res.status, body: data };
        }))
        .then(({ status, body }) => {
            if (status === 200 && body.success) {
                showQuickAuthAlert(body.message, true);
                if (window.AltaqwaNotify && window.AltaqwaNotify.show) {
                    window.AltaqwaNotify.show({
                        type: action === 'signup' ? 'signup_success' : 'login_success',
                        title: action === 'signup' ? 'Marhaban & Welcome!' : 'Assalamu Alaikum!',
                        message: body.message
                    });
                }
                setTimeout(() => {
                    window.location.href = body.redirect_url;
                }, 400);
            } else {
                btn.disabled = false;
                btnText.classList.remove('d-none');
                btnText.style.display = 'inline';
                btnSpinner.classList.add('d-none');
                btnSpinner.style.display = 'none';
                const validationMsg = body && body.errors
                    ? Object.values(body.errors).reduce((acc, list) => acc.concat(list || []), [])[0]
                    : null;
                showQuickAuthAlert(validationMsg || body.message || 'Authentication failed. Please verify your details.');
            }
        })
        .catch(err => {
            btn.disabled = false;
            btnText.classList.remove('d-none');
            btnText.style.display = 'inline';
            btnSpinner.classList.add('d-none');
            btnSpinner.style.display = 'none';
            showQuickAuthAlert('Network error. Please try again.');
        });
    }

    // Close on backdrop click & Esc key
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('quickAuthModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeQuickAuthModal();
                }
            });
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' || e.keyCode === 27) {
                closeQuickAuthModal();
            }
        });
    });
</script>