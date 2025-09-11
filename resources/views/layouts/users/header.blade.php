    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

   <!-- Offcanvas Menu Begin -->
    <div class="offcanvas-menu-overlay"></div>
        <div class="offcanvas-menu-wrapper">
            <div class="offcanvas__logo">
                <a href="{{route('home')}}"><img src="{{ assetx('frontend', 'img/logo.png')}}" alt=""></a>
            </div>
        <div id="mobile-menu-wrap"></div>
            <div class="offcanvas__phone__num text-center mt-3">
                <a href="https://wa.me/6281234567890" target="_blank" 
                class="btn btn-success w-100 py-3 d-flex align-items-center justify-content-center fs-4 fw-bold">
                    <i class="fa fa-whatsapp me-2 text-white" style="font-size: 1.5em;"></i>
                    Hubungi via WhatsApp
                </a>

            </div>
        </div>
    <!-- Offcanvas Menu End -->


    <!-- Header Section Begin -->
    <header class="header">
        <div class="container">
            <div class="row">
                <div class="col-lg-2">
                    <div class="header__logo">
                        <a href="{{route('home')}}"><img src="{{ assetx('frontend', 'img/logo.png')}}" alt=""></a>
                    </div>
                </div>
                <div class="col-lg-10">
                    <div class="header__nav">
                        <nav class="header__menu">
                            <ul>
                                <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li class="{{ request()->routeIs('blog') ? 'active' : '' }}">
                                    <a href="{{ route('blog') }}">Blog</a>
                                </li>
                                <li class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                                    <a href="{{ route('contact') }}">Contact</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
            <div class="canvas__open">
                <span class="fa fa-bars"></span>
            </div>
        </div>
    </header>
    <!-- Header Section End -->