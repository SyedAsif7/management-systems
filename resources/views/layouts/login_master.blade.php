<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('page_title', Qs::getSystemName() . ' — Institute Portal')</title>

    @include('partials.login.inc_top')
    @include('partials.pwa_head')
</head>

<body>
@include('partials.login.header')
@yield('content')
@include('partials.login.footer')
@include('partials.floating_whatsapp')
@include('partials.personalized_notification')

<script src="{{ asset('assets/js/instantpage.min.js') }}" type="module"></script>
@include('partials.pwa_scripts')
<script>window.ALTAQWA_LOCALE = "{{ app()->getLocale() === 'roman' ? 'roman' : 'en' }}";</script>
<script src="{{ asset('assets/js/roman-urdu.js') }}?v=20261230b"></script>
</body>

</html>
