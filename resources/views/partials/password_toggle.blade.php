<style>
    .altaqwa-pw-wrap {
        position: relative;
        display: block;
        width: 100%;
    }
    .altaqwa-pw-wrap input {
        padding-right: 42px !important;
    }
    .altaqwa-pw-wrap input::-ms-reveal,
    .altaqwa-pw-wrap input::-ms-clear {
        display: none;
    }
    .altaqwa-pw-wrap.has-invalid ~ .invalid-feedback {
        display: block;
    }
    .altaqwa-pw-eye {
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        width: 30px;
        height: 30px;
        border: none;
        background: transparent;
        color: #5F7369;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        cursor: pointer;
        border-radius: 6px;
        z-index: 4;
        transition: color 0.15s ease, background-color 0.15s ease;
    }
    .altaqwa-pw-eye:hover,
    .altaqwa-pw-eye:focus {
        color: #063D2E;
        background-color: rgba(6, 61, 46, 0.08);
        outline: none;
    }
    .altaqwa-pw-eye[aria-pressed="true"] {
        color: #0A5C45;
    }
</style>
<script>
    (function () {
        var EYE_SHOW_SVG = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
        var EYE_HIDE_SVG = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>';

        function attachPasswordToggle(input) {
            if (!input || input.dataset.pwToggleAttached === '1' || input.hasAttribute('data-no-pw-toggle')) {
                return;
            }
            if (!input.parentNode) {
                return;
            }

            input.dataset.pwToggleAttached = '1';

            var wrap = document.createElement('div');
            wrap.className = 'altaqwa-pw-wrap' + (input.classList.contains('is-invalid') ? ' has-invalid' : '');
            input.parentNode.insertBefore(wrap, input);
            wrap.appendChild(input);

            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'altaqwa-pw-eye';
            btn.setAttribute('aria-label', 'Show password');
            btn.setAttribute('aria-pressed', 'false');
            btn.setAttribute('title', 'Show password');
            btn.innerHTML = EYE_SHOW_SVG;

            btn.addEventListener('click', function () {
                var isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
                btn.setAttribute('title', isHidden ? 'Hide password' : 'Show password');
                btn.innerHTML = isHidden ? EYE_HIDE_SVG : EYE_SHOW_SVG;
            });

            wrap.appendChild(btn);
        }

        window.initAltaqwaPasswordToggles = function (root) {
            var scope = root || document;
            scope.querySelectorAll('input[type="password"]').forEach(attachPasswordToggle);
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function () {
                window.initAltaqwaPasswordToggles(document);
            });
        } else {
            window.initAltaqwaPasswordToggles(document);
        }
    })();
</script>
