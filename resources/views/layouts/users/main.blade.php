<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="HVAC Template">
    <meta name="keywords" content="HVAC, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HVAC | Template</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="{{ assetx('frontend', 'css/bootstrap.min.css')}}" type="text/css">
    <link rel="stylesheet" href="{{ assetx('frontend', 'css/font-awesome.min.css')}}" type="text/css">
    <link rel="stylesheet" href="{{ assetx('frontend', 'css/elegant-icons.css')}}" type="text/css">
    <link rel="stylesheet" href="{{ assetx('frontend', 'css/nice-select.css')}}" type="text/css">
    <link rel="stylesheet" href="{{ assetx('frontend', 'css/magnific-popup.css')}}" type="text/css">
    <link rel="stylesheet" href="{{ assetx('frontend', 'css/jquery-ui.min.css')}}" type="text/css">
    <link rel="stylesheet" href="{{ assetx('frontend', 'css/owl.carousel.min.css')}}" type="text/css">
    <link rel="stylesheet" href="{{ assetx('frontend', 'css/slicknav.min.css')}}" type="text/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="{{ assetx('frontend' ,'css/style.css')}}" type="text/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/venobox@2.0.7/dist/venobox.min.css" />
</head>

<body>

    @include('layouts.users.header')
    @yield('content')
    @include('layouts.users.footer')



    <!-- Js Plugins -->
    <script src="{{ assetx('frontend', 'js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{ assetx('frontend', 'js/bootstrap.min.js')}}"></script>
    <script src="{{ assetx('frontend', 'js/jquery.nice-select.min.js')}}"></script>
    <script src="{{ assetx('frontend', 'js/jquery-ui.min.js')}}"></script>
    <script src="{{ assetx('frontend', 'js/jquery.magnific-popup.min.js')}}"></script>
    <script src="{{ assetx('frontend', 'js/mixitup.min.js')}}"></script>
    <script src="{{ assetx('frontend', 'js/jquery.slicknav.js')}}"></script>
    <script src="{{ assetx('frontend', 'js/owl.carousel.min.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="{{ assetx('frontend', 'js/main.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/venobox@2.0.7/dist/venobox.min.js"></script>
</body>

</html>