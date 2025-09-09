<!DOCTYPE html>
<html lang="{{ setting('general.app_locale') }}">

    <head>

        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        {!! SEOMeta::generate() !!}
        {!! OpenGraph::generate() !!}
        {!! Twitter::generate() !!}
        {!! JsonLd::generate() !!}
        {{-- {!! JsonLdMulti::generate() !!} --}}

        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ assetx('template','images/favicon.ico') }}">

        <!-- Plugin css -->
        @stack('plugin_styles')

        <!-- App css -->
        <link href="{{ assetx('template','css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />

        <!-- Icons -->
        <link href="{{ assetx('template','css/icons.min.css') }}" rel="stylesheet" type="text/css" />

        <!-- Custom css -->
        @stack('styles')
    </head>

    <!-- body start -->
    <body data-menu-color="light" data-sidebar="default">

        <!-- Begin page -->
        <div id="app-layout">


            <!-- Topbar Start -->
            @include('layouts.admin.header')
            <!-- end Topbar -->

            <!-- Left Sidebar Start -->
            @include('layouts.admin.sidebar')
            <!-- Left Sidebar End -->

            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->

            <div class="content-page">
                <div class="content">
                    <div class="container-fluid">
                        <x-breadcrumbs />
                        @yield('content')
                    </div>
                </div> <!-- content -->

                <!-- Footer Start -->
                @include('layouts.admin.footer')
                <!-- end Footer -->

            </div>
            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->

        </div>
        <!-- END wrapper -->

        <script>
            window.__swal_success = @json(session('success'));
            window.__swal_error   = @json(session('error'));
        </script>

        <!-- Vendor -->
        <script src="{{ assetx('template','libs/jquery/jquery.min.js') }}"></script>
        <script src="{{ assetx('template','libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ assetx('template','libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ assetx('template','libs/node-waves/waves.min.js') }}"></script>
        <script src="{{ assetx('template','libs/waypoints/lib/jquery.waypoints.min.js') }}"></script>
        <script src="{{ assetx('template','libs/jquery.counterup/jquery.counterup.min.js') }}"></script>
        <script src="{{ assetx('template','libs/feather-icons/feather.min.js') }}"></script>
        <script src="{{ assetx('cdn','https://cdn.jsdelivr.net/npm/sweetalert2@11') }}"></script>
        <script src="{{ assetx('template','js/greetings.js') }}"></script>
        <script src="{{ assetx('component','js/sweetalert2-session.js') }}"></script>

        <!-- Plugin script -->
        @stack('plugin_scripts')

        <!-- Script -->
        @stack('scripts')

        <!-- App js-->
        <script src="{{ assetx('template','js/app.js') }}"></script>
    </body>
</html>
