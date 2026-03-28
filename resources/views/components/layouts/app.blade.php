<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Task Leader') }}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" />

    <!-- ================= CSS ================= -->

    <!-- Cropper CSS -->
    <link rel="stylesheet" href="https://unpkg.com/cropperjs@1.5.13/dist/cropper.min.css">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- Vendors -->
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendors.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/daterangepicker.min.css') }}">

    <!-- Theme -->
    <link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}">

    <!-- ================= Laravel / Livewire ================= -->

    @vite(['resources/js/app.js', 'resources/js/livewire-modals.v3.js'])
    @livewireStyles

    <!-- ================= JS (ORDER IS CRITICAL) ================= -->

    <!-- ✅ 1. Cropper FIRST -->
    {{-- <script src="https://unpkg.com/cropperjs@1.5.13/dist/cropper.min.js"></script>

    <!-- ✅ 2. Alpine (ONLY ONCE) -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script> --}}

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>

</head>

<body>

    <!-- Navigation -->
    <livewire:layout.navigation />

    <!-- Header -->
    <livewire:layout.header />

    <!-- Main Content -->
    <main class="nxl-container">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <livewire:layout.footer />

    <!-- Theme Customizer -->
    <livewire:layout.themeCustomizer />

    <!-- ================= JS ================= -->

    <!-- Vendors -->
    <script src="{{ asset('assets/vendors/js/vendors.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/circle-progress.min.js') }}"></script>

    <!-- App Init -->
    <script src="{{ asset('assets/js/common-init.min.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard-init.min.js') }}"></script>
    <script src="{{ asset('assets/js/theme-customizer-init.min.js') }}"></script>

    <!-- Livewire Sortable -->
    <script src="https://cdn.jsdelivr.net/gh/livewire/sortable@v1.x.x/dist/livewire-sortable.js"></script>

    <!-- ================= Livewire ================= -->

    @livewireScripts

    <!-- Custom Page Scripts -->
    @stack('scripts')

    <!-- ================= DEBUG (REMOVE LATER) ================= -->
    <script>
        console.log('Cropper loaded:', typeof Cropper); // should be "function"
        console.log('Cropper11:', window.Cropper);
    </script>
<script>
    // document.addEventListener('DOMContentLoaded', function () {
    //     window.Cropper = window.Cropper || Cropper;
    // });
</script>
</body>

</html>
