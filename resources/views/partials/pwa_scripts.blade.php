<!-- PWA Service Worker Registration & App Install Handler -->
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
            navigator.serviceWorker.register('{{ asset('sw.js') }}', { scope: '/' })
                .then(function(reg) {
                    console.log('[AL-TAQWA PWA] Service Worker active with scope:', reg.scope);
                })
                .catch(function(err) {
                    console.warn('[AL-TAQWA PWA] Service Worker registration failed:', err);
                });
        });
    }

    // Capture beforeinstallprompt for Android & Chromium browsers
    let deferredInstallPrompt = null;
    window.addEventListener('beforeinstallprompt', function(e) {
        e.preventDefault();
        deferredInstallPrompt = e;
        window.deferredPWAInstallPrompt = e;
        window.dispatchEvent(new CustomEvent('pwa-install-ready'));
    });

    window.addEventListener('appinstalled', function() {
        console.log('[AL-TAQWA PWA] App successfully installed on home screen.');
        deferredInstallPrompt = null;
    });
</script>

@include('partials.password_toggle')
