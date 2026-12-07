<!doctype html>
<html lang="en">
<!-- Mirrored from bootstrapget.com/demos/medflex-medical-admin-template/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 31 Jan 2025 10:04:47 GMT -->

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title')</title>

    <!-- Meta -->
    <meta
        name="description"
        content="Marketplace for Bootstrap Admin Dashboards" />
    <meta
        property="og:title"
        content="Admin Templates - Dashboard Templates" />
    <meta
        property="og:description"
        content="Marketplace for Bootstrap Admin Dashboards" />
    <meta property="og:type" content="Website" />
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.svg') }}" />

    <!-- *************
		************ CSS Files *************
	************* -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/remix/remixicon.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/main.min.css') }}" />
    <link rel="stylesheet" href="https://jsdelivr.net" />


    <!-- *************
		************ Vendor Css Files *************
	************ -->

    <!-- Scrollbar CSS -->
    <link
        rel="stylesheet"
        href="{{ asset('assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}" />
</head>

<body>

@include('layouts.preloader')
    <!-- Page wrapper starts -->
    <div class="page-wrapper">
        @include('layouts.header')
        <!-- Main container starts -->
        <div class="main-container">
            @include('layouts.sidebar')
            <!-- App container starts -->
            <div class="app-container">
                @yield('content')
                @include('layouts.footer')
            </div>
        </div>
    </div>

    <!-- *************
			************ JavaScript Files *************
		************* -->
    <!-- Required jQuery first, then Bootstrap Bundle JS -->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/moment.min.js') }}"></script>

    <!-- *************
			************ Vendor Js Files *************
		************* -->

    <!-- Overlay Scroll JS -->
    <script src="{{ asset('assets/vendor/overlay-scroll/jquery.overlayScrollbars.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/overlay-scroll/custom-scrollbar.js') }}"></script>

    <!-- Apex Charts -->
    <script src="{{ asset('assets/vendor/apex/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/apex/custom/home/patients.js') }}"></script>
    <script src="{{ asset('assets/vendor/apex/custom/home/treatment.js') }}"></script>
    <script src="{{ asset('assets/vendor/apex/custom/home/available-beds.js') }}"></script>
    <script src="{{ asset('assets/vendor/apex/custom/home/earnings.js') }}"></script>
    <script src="{{ asset('assets/vendor/apex/custom/home/gender-age.js') }}"></script>
    <script src="{{ asset('assets/vendor/apex/custom/home/claims.js') }}"></script>

    <!-- Custom JS files -->
    <script src="{{ asset('assets/js/custom.js') }}"></script>
</body>

<!-- Mirrored from bootstrapget.com/demos/medflex-medical-admin-template/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 31 Jan 2025 10:05:24 GMT -->

</html>