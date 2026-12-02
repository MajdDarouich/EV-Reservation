<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="layout-menu-fixed layout-compact" data-assets-path="{{ asset('/assets') . '/' }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}" data-skin="default" data-base-url="{{ url('/') }}" data-framework="laravel" data-bs-theme="dark" data-template="ev-reservation">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>
        @yield('title') | {{ config('variables.templateName') }}
    </title>
    <meta name="description" content="{{ config('variables.templateDescription') }}" />
    <meta name="keywords" content="{{ config('variables.templateKeyword') }}" />
    <meta property="og:title" content="{{ config('variables.ogTitle') }}" />
    <meta property="og:type" content="{{ config('variables.ogType') }}" />
    <meta property="og:site_name" content="{{ config('variables.creatorName') }}" />
    <meta name="robots" content="noindex, nofollow" />
    <!-- laravel CRUD token -->
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('ev-reservation.svg') }}" />

    <!-- Include Styles -->
    @include('layouts/sections/styles')

    <!-- Include Scripts for customizer, helper, analytics, config -->
    @include('layouts/sections/scriptsIncludes')
</head>

<body>
    <!-- Layout Content -->
    @yield('layoutContent')
    <!--/ Layout Content -->

    <!-- Include Scripts -->
    @include('layouts/sections/scripts')
    @auth
        @if (auth()->user()->hasAnyRole(['support staff', 'station manager', 'Super Admin']))
            @include('_partials.firebase')
        @endif
    @endauth
</body>

</html>