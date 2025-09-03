<!DOCTYPE html>
<html lang="en">
    <head>

        <meta charset="utf-8" />
        <title>{{ $title ?? "Error" }} - {{ config('app.name') }}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ assetx('template','images/favicon.ico') }}">

        <!-- App css -->
        <link href="{{ assetx('template','css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />

        <!-- Icons -->
        <link href="{{ assetx('template','css/icons.min.css') }}" rel="stylesheet" type="text/css" />

    </head>

    <body class="bg-primary-subtle">

        <!-- Begin page -->
        <div class="maintenance-pages">
            <div class="container-fluid p-0">
                <div class="row">

                    @yield('content')

                </div>
            </div>
        </div>
        <!-- END wrapper -->

        <!-- Vendor -->
        <script src="{{ assetx('template','libs/jquery/jquery.min.js') }}"></script>
        <script src="{{ assetx('template','libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ assetx('template','libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ assetx('template','libs/node-waves/waves.min.js') }}"></script>
        <script src="{{ assetx('template','libs/waypoints/lib/jquery.waypoints.min.js') }}"></script>
        <script src="{{ assetx('template','libs/jquery.counterup/jquery.counterup.min.js') }}"></script>
        <script src="{{ assetx('template','libs/feather-icons/feather.min.js') }}"></script>

        <!-- App js-->
        <script src="{{ assetx('template','js/app.js') }}"></script>

    </body>
</html>
