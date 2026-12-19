@php
    $__gaId = trim((string) (\App\Helpers\Qs::getSetting('ga4_measurement_id') ?: env('GA4_MEASUREMENT_ID', '')));
@endphp
@if($__gaId !== '' && preg_match('/^G-[A-Z0-9]{6,16}$/i', $__gaId))
<!-- Google Analytics 4 (GA4) -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $__gaId }}"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '{{ $__gaId }}', { anonymize_ip: true });
</script>
@endif
