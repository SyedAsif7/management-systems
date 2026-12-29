(function () {
    'use strict';

    var COOKIE_NAME = 'altaqwa_locale';
    var STORAGE_KEY = 'altaqwa_locale';

    // Exact phrase dictionary: natural Roman Urdu mixed smoothly with familiar English academic words
    var PHRASES = {
        // Navigation & Global Actions
        "Home": "Home",
        "Courses": "Courses",
        "Courses & Programs": "Courses aur Programs",
        "Departments": "Shobay",
        "Academic Departments": "Academic Departments (Shobay)",
        "Zikr & Durood": "Zikr & Durood",
        "Zikr & Durood Sanctuary": "Zikr aur Durood Corner",
        "Verify Sanad": "Sanad Check",
        "Verify Sanad ↗": "Sanad Check ↗",
        "Verify Sanad Certificate": "Sanad Certificate Verify Karein",
        "Verify Sanad Certificate ↗": "Sanad Certificate Verify Karein ↗",
        "Verify Certificate Online ↗": "Online Certificate Verify Karein ↗",
        "Scholars": "Asatizah",
        "Meet Our Scholars": "Hamare Asatizah se Milein",
        "About & Admissions": "Taaruf & Dakhila",
        "Login": "Login",
        "Sign Up": "Register",
        "Student Hub": "Student Hub",
        "Student Hub ↗": "Student Hub ↗",
        "Academic Dashboard": "Academic Dashboard",
        "Academic Dashboard ↗": "Academic Dashboard ↗",
        "Public Website": "Website Dekhein",
        "Account settings": "Account Settings",
        "My profile": "Meri Profile",
        "Logout": "Logout Karein",
        "Notifications": "Notifications",
        "Back to Homepage": "Homepage Par Wapas Jayein",
        "Back to Course": "Course Par Wapas Jayein",
        "Go Back": "Wapas Jayein",
        "View All": "Sab Dekhein",
        "Close": "Band Karein",
        "Cancel": "Cancel Karein",
        "Save": "Save Karein",
        "Apply": "Apply Karein",
        "Submit": "Submit Karein",

        // Homepage Hero & Stats
        "Cultivate Sacred Knowledge.": "Deeni Ilm Hasil Karein.",
        "Rooted in Sunnah, Designed for Life.": "Sunnat ke Mutabiq, Zindagi ke Liye.",
        "Connect your heart with the Noble Qur’an, Islamic jurisprudence, classical Arabic, and Prophetic character through structured live online programs under qualified scholars.": "Maahir Asatizah ki nigrani mein structured live online classes ke zariye apna dil Qur'an-e-Kareem, Fiqh, Classical Arabic aur Nabawi Akhlaq se jodein.",
        "Explore All 12 Courses ↗": "Tamam 12 Courses Dekhein ↗",
        "Apply for Admission ↗": "Dakhila ke Liye Apply Karein ↗",
        "Live Interactive Sessions": "Live Interactive Classes",
        "Brothers & Sisters Batches": "Brothers aur Sisters ke Alag Batches",
        "Worldwide Online Access": "Duniya Bhar se Online Access",
        "Verified Sanad & Certificates": "Tasdeeq Shuda Sanad aur Certificates",
        "Certified Courses": "Certified Courses",
        "Interactive Classrooms": "Interactive Classrooms",
        "All Learners": "Tamam Talaba",
        "Brothers & Sisters": "Brothers aur Sisters",
        "Institute of Islamic Studies": "Institute of Islamic Studies",
        "Official Programs": "Official Programs",
        "Featured Academic Courses": "Khas Academic Courses",
        "Every course features the official AL-TAQWA Institute of Islamic Studies syllabus, dedicated scholars, live classes, and digital certification.": "Har course mein AL-TAQWA Institute ka official syllabus, maahir Asatizah, live classes aur digital certificate shamil hai.",
        "Browse All 12 Courses & Schedules ↗": "Tamam 12 Courses aur Timings Dekhein ↗",
        "View Full Syllabus Breakdown Across All 7 Departments →": "Tamam 7 Departments ka Mukammal Syllabus Dekhein →",
        "Our Guiding Ethos": "Hamara Taleemi Maqsad",
        "The Three Pillars of": "AL-TAQWA ke Teen Bunyadi Sutoon —",
        "Sacred Islamic knowledge is not merely academic data — it transforms intellect, character, and spirit.": "Deeni ilm sirf kitaabi maloomat nahi hai — balki yeh aql, kirdar aur rooh ko sanwar deta hai.",
        "Sacred Knowledge": "Deeni Ilm",
        "Moral Cultivation": "Akhlaqi Tarbiyat",
        "Spiritual Purity": "Roohani Pakeezgi",
        "Meet Our Scholars & Ustadhs": "Hamare Ulama aur Asatizah se Milein",
        "Explore our 7 specialized academic departments across Qur'anic Sciences, Hadith, Fiqh, Aqeedah, History, Arabic & Urdu, and Community Education.": "Hamare 7 mukhtas Academic Departments dekhein — Qur'an, Hadith, Fiqh, Aqeedah, Islamic History, Arabic/Urdu aur Community Education.",

        // Academic Departments & Programs
        "Academic Departments Overview": "Academic Departments ka Jaiza",
        "Explore All Courses →": "Tamam Courses Dekhein →",
        "Explore All Courses": "Tamam Courses Dekhein",
        "Browse Departments": "Departments Dekhein",
        "Coming soon": "Jald Aa Raha Hai",
        "Coming Soon": "Jald Aa Raha Hai",
        "Department of Qur’anic Studies": "Shoba-e-Uloom-ul-Qur'an (Qur'anic Studies)",
        "Department of Hadith & Sunnah Studies": "Shoba-e-Hadith aur Sunnah",
        "Department of Fiqh & Shariah Studies": "Shoba-e-Fiqh aur Shariah",
        "Department of Aqeedah & Islamic Theology": "Shoba-e-Aqeedah aur Theology",
        "Department of Islamic History & Civilization": "Shoba-e-Islamic History aur Tahzeeb",
        "Department of Arabic & Islamic Languages": "Shoba-e-Arabic aur Islamic Languages",
        "Department of Islamic Education & Community Development": "Shoba-e-Islamic Tarbiyah aur Community Development",
        "View Matching Courses": "Is Department ke Courses Dekhein",
        "Browse Matching Courses →": "Is Department ke Courses Dekhein →",

        // Courses Explorer & Filters
        "Explore Our Courses": "Hamare Courses Dekhein",
        "Browse structured Islamic courses by department, level, or program format.": "Department, level ya program ki qism ke hisab se Islamic courses dekhein.",
        "Find Your Course": "Apna Course Talash Karein",
        "Search Courses": "Course Search Karein",
        "Browse by Department": "Department ke Hisab se Dekhein",
        "Program Type": "Program ki Qism",
        "All Departments": "Tamam Departments",
        "All Program Types": "Tamam Program Types",
        "Clear all": "Sab Saaf Karein",
        "Clear Filters": "Filters Saaf Karein",
        "Reset Filters": "Filters Reset Karein",
        "Enroll Now": "Abhi Dakhila Lein",
        "Enroll Now →": "Abhi Dakhila Lein →",
        "Free Enrollment": "Muft Dakhila",
        "Free Program": "Muft Program",
        "Enrolled": "Dakhila Mukammal",
        "Open Classroom": "Classroom Kholein",
        "Open Classroom →": "Classroom Kholein →",
        "View Details": "Tafseel Dekhein",
        "View Details →": "Tafseel Dekhein →",
        "No matching courses found": "Aapki search se milta koi course nahi mila",
        "Try clearing a filter or searching another keyword.": "Koi doosra lafz search karein ya filter clear karein.",

        // Auth: Login, Register, OTP, 2FA
        "Login ID or Registered Email": "Login ID ya Registered Email",
        "Enter your Email or Username": "Apna Email ya Username likhein",
        "Password": "Password",
        "Enter your Password": "Apna Password likhein",
        "Remember me": "Mujhe yaad rakhein",
        "Forgot password?": "Password bhool gaye?",
        "Sign In to Institute": "Institute Mein Login Karein",
        "New Talib-ul-Ilm?": "Kya aap naye Talib-ul-Ilm hain?",
        "Create New Account": "Naya Account Banayein",
        "Full Name": "Poora Naam",
        "Email Address": "Email Address",
        "Phone Number": "Mobile Number",
        "Confirm Password": "Password Dobara Likhein",
        "Already have an account?": "Kya aapka account pehle se bana hai?",
        "Verify Your Identity": "Apni Pehchan Verify Karein",
        "6-Digit Verification Code": "6-Hinson ka Verification Code",
        "Trust this browser for 30 days": "Is browser par 30 din bharosa karein",
        "Use a recovery code": "Backup recovery code istemal karein",
        "Use 6-digit code instead": "6-hinson ka code istemal karein",
        "Verify & Enter Portal": "Verify Karein aur Portal Kholein",
        "Resend Email Verification Code": "Email Code Dobara Bhejein",
        "Cancel and Return to Sign In": "Cancel Karein aur Login Par Jayein",

        // Student Dashboard & Sidebar
        "Dashboard": "Dashboard",
        "Store": "Store",
        "Community & Chat": "Community aur Chat",
        "Hifz Daily Tracker": "Hifz Rozana Tracker",
        "My Courses": "Mere Courses",
        "My Enrolled Courses": "Mere Enrolled Courses",
        "Live Classes": "Live Classes",
        "Daily Sabaq": "Rozana Sabaq",
        "My Account": "Mera Account",
        "Account Settings": "Account Settings",
        "Active": "Active",
        "Upcoming": "Aane Wali",
        "Completed": "Mukammal",
        "Live": "Abhi Live",
        "View Hub": "Hub Kholein",
        "Join Live →": "Live Join Karein →",
        "View Sabaq →": "Sabaq Dekhein →",
        "Open Classroom →": "Classroom Kholein →",
        "Open My Courses →": "Mere Courses Kholein →",
        "Join Class": "Class Join Karein",
        "Class is in progress": "Class abhi chal rahi hai",
        "Join button activates when the class goes live": "Class shuru hone par Join button chalu ho jayega",
        "Remind me": "Yaad Dilayein",
        "Watch Replay": "Recording Dekhein",
        "Class Recording Replay": "Class ki Recording",
        "Start Test": "Test Shuru Karein",
        "Class Test": "Class Test",
        "No live classes scheduled right now.": "Abhi koi live class scheduled nahi hai.",
        "No upcoming classes scheduled.": "Abhi koi aane wali class scheduled nahi hai.",
        "No completed classes yet.": "Abhi tak koi mukammal class nahi hui.",
        "Exit Class": "Class se Bahar Niklein",
        "Open in New Window": "Nayi Window mein Kholein",

        // Checkout & Taqwa Coins
        "Confirm Your Enrollment": "Apna Dakhila Confirm Karein",
        "Review your program summary, apply Taqwa Coins or a promo code, and finish in one step.": "Apne course ki tafseel dekhein, Taqwa Coins ya promo code lagayein aur ek step mein dakhila mukammal karein.",
        "ORDER SUMMARY": "Order ki Tafseel",
        "Billing Plan": "Fee Plan",
        "One-Time Course Fee": "Ek Baar ki Course Fee",
        "Plan Tuition": "Course Fee",
        "Total Payable": "Kul Adaigi",
        "Redeem Taqwa Coins": "Taqwa Coins Istemal Karein",
        "Have a Promotional Coupon?": "Kya aapke paas Coupon Code hai?",
        "How Students Earn Taqwa Coins": "Students Taqwa Coins Kaise Kamate Hain",
        "Live Class Attendance": "Live Class Haazri",
        "Attend scheduled live classrooms to earn Taqwa Coins.": "Scheduled live classes attend karein aur Taqwa Coins kamayein.",
        "Hifz Memorization Milestones": "Hifz ke Mukammal Marahil",
        "Complete new Sabaq portions and quarterly Manzil cycles.": "Naya Sabaq aur Manzil mukammal karne par Coins hasil karein.",
        "Admin Merit & Extra Tasks": "Admin ki Taraf se Inam aur Extra Tasks",
        "Contribute to the global collective Durood & Zikr tally.": "Durood aur Zikr ki majmuai tadad mein hissa lein.",

        // Verify Certificate / Sanad
        "Verify Authentic Sanad & Marksheet": "Asli Sanad aur Marksheet Verify Karein",
        "Verify Certificate": "Certificate Verify Karein",
        "Print / Download Sanad PDF": "Sanad PDF Print / Download Karein",
        "Official Marksheet": "Official Marksheet",
        "Result Card": "Result Card",
        "Report Card": "Report Card",

        // My Account & Profile
        "My Account & Profile": "Mera Account aur Profile",
        "Profile & Details": "Profile aur Tafseelat",
        "Courses & Purchases": "Courses aur Kharidari",
        "Password & Security": "Password aur Security",
        "Update Profile Picture": "Profile Photo Badlein",
        "Choose Photo": "Photo Chunein",
        "Update Password": "Password Tabdeel Karein",
        "Current Password": "Maujooda Password",
        "New Password": "Naya Password",
        "Member ID": "Member ID",
        "Member Since": "Shamil Hone ki Tareekh",
        "Two-Factor Authentication (Teacher & Admin 2FA)": "Two-Factor Authentication (Teacher aur Admin 2FA)",

        // Mobile Bottom Bar
        "Halqas": "Halqas",
        "Classes": "Classes",
        "Tasbeeh": "Tasbeeh",
        "Sabaq": "Sabaq",
        "Sanads": "Sanads",
        "Chat": "Chat"
    };

    // Placeholders map
    var PLACEHOLDERS = {
        "Search by course title, topic, or keyword...": "Course ka naam, topic ya lafz likh kar search karein...",
        "Enter your Email or Username": "Apna Email ya Username likhein",
        "Enter your Password": "Apna Password likhein",
        "E.G. TAQWA50": "Misal: TAQWA50",
        "Search by name, email...": "Naam ya email se search karein...",
        "Enter Certificate / Enrollment Code (e.g. AL-TQ-2026-...)": "Certificate ya Enrollment Code daalein...",
        "6-digit app code": "App ka 6-hinson wala code",
        "Enter 6-digit email code": "Email ka 6-hinson wala code"
    };

    // Dynamic regex phrase rules (applied when exact phrase match isn't hit)
    var PATTERNS = [
        [/^View Programs \((\d+)\)\s*→?$/, function (_, n) { return "Programs Dekhein (" + n + ") →"; }],
        [/^Showing (\d+) of (\d+) courses?$/i, function (_, a, b) { return b + " mein se " + a + " courses dikh rahe hain"; }],
        [/^(\d+) Programs?$/i, function (_, n) { return n + " Programs"; }],
        [/^(\d+) Courses?$/i, function (_, n) { return n + " Courses"; }],
        [/^\+(\d+) Coins \/ Live Class$/i, function (_, n) { return "+" + n + " Coins / Live Class"; }],
        [/^\+(\d+) Coins \/ Milestone$/i, function (_, n) { return "+" + n + " Coins / Marhala"; }],
        [/^\+(\d+) Coins \/ 100 Counts$/i, function (_, n) { return "+" + n + " Coins / 100 Ginti"; }],
        [/^Pay (₹[\d,.]+) via Razorpay$/i, function (_, amt) { return "Razorpay se " + amt + " Ada Karein"; }],
        [/^Balance:\s*(\d+)\s*Coins/i, function (_, n) { return "Balance: " + n + " Coins"; }],
        [/^Assalamu Alaikum,\s*(.+)$/i, function (_, name) { return "Assalamu Alaikum, " + name; }],
        [/^Earned (\d+) Taqwa Coins for attending live class:\s*(.+)$/i, function (_, n, t) { return "Live class attend karne par " + n + " Taqwa Coins mile: " + t; }]
    ];

    var originals = new WeakMap();
    var attrOriginals = new WeakMap();
    var REVERSE_PHRASES = {
        "Taaruf & Dakhila": "About & Admissions",
        "Taaruf aur Dakhila": "About & Admissions",
        "Sanad Check": "Verify Sanad",
        "Sanad Check ↗": "Verify Sanad ↗",
        "Sanad Verify Karein": "Verify Sanad",
        "Sanad Verify Karein ↗": "Verify Sanad ↗",
        "Departments (Shobay)": "Departments",
        "Shobay": "Departments",
        "Asatizah": "Scholars",
        "Register": "Sign Up",
        "Account Banayein": "Sign Up",
        "Website Dekhein": "Public Website",
        "Meri Profile": "My profile",
        "Logout Karein": "Logout",
        "Mere Courses": "My Courses",
        "Mere Enrolled Courses": "My Enrolled Courses",
        "Rozana Sabaq": "Daily Sabaq",
        "Sab Dekhein": "View All"
    };
    Object.keys(PHRASES).forEach(function (enKey) {
        var romVal = PHRASES[enKey];
        if (romVal && romVal !== enKey && !Object.prototype.hasOwnProperty.call(REVERSE_PHRASES, romVal)) {
            REVERSE_PHRASES[romVal] = enKey;
        }
    });
    var activeLocale = 'en';
    var observer = null;
    var applyTimer = null;

    function readCookie(name) {
        var match = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
        return match ? decodeURIComponent(match[1]) : '';
    }

    function detectInitialLocale() {
        if (window.ALTAQWA_LOCALE === 'roman' || window.ALTAQWA_LOCALE === 'en') {
            return window.ALTAQWA_LOCALE;
        }
        var c = readCookie(COOKIE_NAME);
        if (c === 'roman' || c === 'en') {
            return c;
        }
        try {
            var s = localStorage.getItem(STORAGE_KEY);
            if (s === 'roman' || s === 'en') return s;
        } catch (e) {}
        return 'en';
    }

    function translateText(raw) {
        if (!raw || typeof raw !== 'string') return raw;
        var trimmed = raw.replace(/\u00A0/g, ' ').replace(/\s+/g, ' ').trim();
        if (!trimmed || trimmed.length > 260) return raw;
        // Skip Arabic blocks or pure numbers/emails/URLs
        if (/[\u0600-\u06FF]/.test(trimmed)) return raw;
        if (/^[\d\s.,₹$%+\-:\/]+$/.test(trimmed)) return raw;
        if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(trimmed)) return raw;

        var lead = raw.match(/^\s*/)[0];
        var trail = raw.match(/\s*$/)[0];

        if (Object.prototype.hasOwnProperty.call(PHRASES, trimmed)) {
            return lead + PHRASES[trimmed] + trail;
        }

        for (var i = 0; i < PATTERNS.length; i++) {
            var rule = PATTERNS[i];
            if (rule[0].test(trimmed)) {
                return lead + trimmed.replace(rule[0], rule[1]) + trail;
            }
        }

        return raw;
    }

    function translateToEnglish(raw) {
        if (!raw || typeof raw !== 'string') return raw;
        var trimmed = raw.replace(/\u00A0/g, ' ').replace(/\s+/g, ' ').trim();
        if (!trimmed) return raw;
        var lead = raw.match(/^\s*/)[0];
        var trail = raw.match(/\s*$/)[0];
        if (Object.prototype.hasOwnProperty.call(REVERSE_PHRASES, trimmed)) {
            return lead + REVERSE_PHRASES[trimmed] + trail;
        }
        return raw;
    }

    function shouldSkipNode(node) {
        var el = node.nodeType === 1 ? node : node.parentElement;
        if (!el) return true;
        if (el.closest('[data-no-translate="1"], script, style, code, pre, textarea')) return true;
        return false;
    }

    function walkAndApply(locale) {
        if (!document.body) return;

        // Text nodes
        var walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
        var node;
        while ((node = walker.nextNode())) {
            if (!node.nodeValue || !node.nodeValue.trim()) continue;
            if (shouldSkipNode(node)) continue;

            if (!originals.has(node)) {
                var initialVal = node.nodeValue;
                var trimmedInitial = initialVal.replace(/\u00A0/g, ' ').replace(/\s+/g, ' ').trim();
                // If page was server-rendered in Roman Urdu, recover English baseline
                if (Object.prototype.hasOwnProperty.call(REVERSE_PHRASES, trimmedInitial)) {
                    originals.set(node, translateToEnglish(initialVal));
                } else {
                    originals.set(node, initialVal);
                }
            }
            var orig = originals.get(node);
            var targetVal = locale === 'roman' ? translateText(orig) : orig;
            if (node.nodeValue !== targetVal) {
                node.nodeValue = targetVal;
            }
        }

        // Input placeholders
        var inputs = document.querySelectorAll('input[placeholder], textarea[placeholder]');
        for (var i = 0; i < inputs.length; i++) {
            var inp = inputs[i];
            if (shouldSkipNode(inp)) continue;
            if (!attrOriginals.has(inp)) {
                attrOriginals.set(inp, inp.getAttribute('placeholder') || '');
            }
            var origPh = attrOriginals.get(inp);
            var nextPh = locale === 'roman' && Object.prototype.hasOwnProperty.call(PLACEHOLDERS, origPh)
                ? PLACEHOLDERS[origPh]
                : origPh;
            if (inp.getAttribute('placeholder') !== nextPh) {
                inp.setAttribute('placeholder', nextPh);
            }
        }
    }

    function updateButtons(locale) {
        document.documentElement.setAttribute('data-altaqwa-locale', locale);
        var btns = document.querySelectorAll('[data-set-locale]');
        for (var i = 0; i < btns.length; i++) {
            var btn = btns[i];
            var isAct = btn.getAttribute('data-set-locale') === locale;
            btn.classList.toggle('is-active', isAct);
            btn.setAttribute('aria-pressed', isAct ? 'true' : 'false');
        }
    }

    function persistLocale(locale, syncServer) {
        document.cookie = COOKIE_NAME + '=' + encodeURIComponent(locale) + ';path=/;max-age=31536000;SameSite=Lax';
        try {
            localStorage.setItem(STORAGE_KEY, locale);
        } catch (e) {}

        if (syncServer) {
            fetch('/locale/' + encodeURIComponent(locale), {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            }).catch(function () {});
        }
    }

    function applyLocale(locale, syncServer) {
        activeLocale = (locale === 'roman') ? 'roman' : 'en';
        updateButtons(activeLocale);
        if (syncServer) {
            persistLocale(activeLocale, true);
        }

        if (activeLocale === 'roman') {
            walkAndApply('roman');
            startObserver();
        } else {
            stopObserver();
            walkAndApply('en');
        }
    }

    function startObserver() {
        if (observer || !document.body || typeof MutationObserver === 'undefined') return;
        observer = new MutationObserver(function () {
            if (activeLocale !== 'roman') return;
            clearTimeout(applyTimer);
            applyTimer = setTimeout(function () {
                walkAndApply('roman');
            }, 60);
        });
        observer.observe(document.body, { childList: true, subtree: true });
    }

    function stopObserver() {
        if (observer) {
            observer.disconnect();
            observer = null;
        }
    }

    document.addEventListener('click', function (e) {
        var btn = e.target && e.target.closest ? e.target.closest('[data-set-locale]') : null;
        if (!btn) return;
        e.preventDefault();
        var chosen = btn.getAttribute('data-set-locale');
        applyLocale(chosen, true);
    });

    function init() {
        var initial = detectInitialLocale();
        activeLocale = initial;
        updateButtons(initial);
        if (initial === 'roman') {
            walkAndApply('roman');
            startObserver();
        }
    }

    window.AlTaqwaRoman = {
        apply: function (locale) { applyLocale(locale, true); },
        getLocale: function () { return activeLocale; }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
