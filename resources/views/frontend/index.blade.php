@extends('layouts.users.main')
@section('content')

    <!-- Hero Section Begin -->
    <section class="hero p-0 m-0">
        {{-- Jika banner lebih dari 1, pakai Swiper --}}
        @if($banners->count() > 1)
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    @foreach($banners as $banner)
                        <div class="swiper-slide">
                            <a href="https://wa.me/{{ $banner->phone }}" target="_blank">
                                <img src="{{ asset('storage/'.$banner->photo) }}"
                                    class="hero-img"
                                    alt="Banner {{ $loop->iteration }}"
                                    style="height:500px;width:100%;">
                            </a>
                        </div>
                    @endforeach
                </div>
                <!-- Navigation -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <!-- Pagination -->
                <div class="swiper-pagination"></div>
            </div>
        {{-- Kalau cuma 1 --}}
        @elseif($banners->count() === 1)
            <a href="https://wa.me/{{ $banners->first()->phone }}?text=Halo" target="_blank">
                <img src="{{ asset('storage/'.$banners->first()->photo) }}"
                    class="hero-img"
                    alt="Banner"
                    style="height:500px;width:100%;">
            </a>
        @endif
    </section>
    <!-- Hero Section End -->

    <!-- Car Section Begin -->
    <section class="car spad">
        <div class="container">
            <div class="row">
                {{-- Sidebar Filter --}}
                <div class="col-lg-3">
                    <div class="car__sidebar">
                        {{-- Search --}}
                        <div class="car__search">
                            <h5>Car Search</h5>
                            <form action="{{ route('home') }}" method="GET">
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search...">
                                <button type="submit"><i class="fa fa-search"></i></button>
                            </form>
                        </div>

                        {{-- Filter --}}
                        <div class="car__filter mt-4">
                            <h5>Car Filter</h5>
                            <form action="{{ route('home') }}" method="GET">
                                <select name="merek_id">
                                    <option value="">Select Brand</option>
                                    @foreach($mereks as $merek)
                                        <option value="{{ $merek->id }}" {{ request('merek_id') == $merek->id ? 'selected' : '' }}>
                                            {{ $merek->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <select name="type_id">
                                    <option value="">Select Type</option>
                                    @foreach($types as $type)
                                        <option value="{{ $type->id }}" {{ request('type_id') == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <select name="tahun">
                                    <option value="">Select Year</option>
                                    @foreach($years as $year)
                                        <option value="{{ $year }}" {{ request('tahun') == $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>

                                <div class="d-flex justify-content-between gap-2 mt-3">
                                    <button type="submit" class="site-btn flex-fill text-center py-1 px-2">
                                        <i class="fa fa-filter me-1"></i> Filter
                                    </button>
                                    <a href="{{ route('home') }}"
                                    class="site-btn bg-light text-dark border flex-fill text-center py-1 px-2 d-flex align-items-center justify-content-center">
                                        <i class="fa fa-undo me-2"></i> Reset
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Content --}}
                <div class="col-lg-9">
                    {{-- Filter Option Top --}}
                    <div class="car__filter__option mb-3">
                        <div class="row">
                            <div class="col-lg-6 col-md-6">
                                <div class="car__filter__option__item d-flex align-items-center gap-2">
                                    <h6>Show On Page</h6>
                                    <form action="{{ route('home') }}" method="GET" id="per-page-form">
                                        {{-- Keep filter values --}}
                                        <input type="hidden" name="search" value="{{ request('search') }}">
                                        <input type="hidden" name="merek_id" value="{{ request('merek_id') }}">
                                        <input type="hidden" name="type_id" value="{{ request('type_id') }}">
                                        <input type="hidden" name="tahun" value="{{ request('tahun') }}">

                                        <select name="per_page" onchange="document.getElementById('per-page-form').submit()">
                                            <option value="15" {{ request('per_page') == 15 ? 'selected' : '' }}>15 Car</option>
                                            <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30 Car</option>
                                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 Car</option>
                                        </select>
                                    </form>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="car__filter__option__item car__filter__option__item--right">
                                    <h6>Sort By</h6>
                                    <select>
                                        <option value="">Price: Highest First</option>
                                        <option value="">Price: Lowest First</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Car List --}}
                    <div class="row">
                        @forelse($cars as $car)
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="car__item">
                                    <div class="swiper carSwiper">
                                        <div class="swiper-wrapper">
                                            @foreach(json_decode($car->images, true) as $image)
                                                <div class="swiper-slide">
                                                    <a class="venobox"
                                                    data-gall="car-gallery-{{ $car->id }}"
                                                    href="{{ asset('storage/'.$image['medium']) }}">
                                                        <img src="{{ asset('storage/'.$image['medium']) }}"
                                                            alt="{{ $car->name }}"
                                                            class="w-100 rounded">
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="swiper-pagination"></div>
                                    </div>

                                    <div class="car__item__text mt-3">
                                        <div class="car__item__text__inner">
                                            <div class="label-date">{{ $car->tahun }}</div>
                                            <h5>{{ $car->name }}</h5>
                                            <div class="car-price">
                                                Rp {{ number_format($car->price, 0, ',', '.') }}
                                            </div>
                                        </div>
                                        <div class="d-flex gap-2 mt-auto">
                                            <a href="{{ route('car.detail', $car->slug) }}"
                                            class="btn btn-outline-info btn-sm flex-fill rounded-pill text-center">
                                                Detail
                                            </a>
                                            <a href="https://wa.me/{{ $car->phone }}?text=Saya%20tertarik%20dengan%20mobil%20{{ urlencode($car->name) }}"
                                            class="btn btn-success btn-sm flex-fill rounded-pill text-center" target="_blank">
                                                Hubungi
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center">
                                <p>No cars found.</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Pagination --}}
                    <div class="pagination__option mt-4">
                        {{ $cars->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Car Section End -->

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (document.querySelector('.mySwiper')) {
                new Swiper(".mySwiper", {
                    loop: true,
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                    },
                    pagination: {
                        el: ".swiper-pagination",
                        clickable: true,
                    },
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev",
                    },
                });
            }

             // Swiper untuk tiap mobil
            document.querySelectorAll('.carSwiper').forEach((el) => {
                new Swiper(el, {
                    loop: true,
                    autoplay: {
                        delay: 3000, // 3 detik per slide
                        disableOnInteraction: false, // tetap auto meski user geser
                    },
                    pagination: {
                        el: el.querySelector('.swiper-pagination'),
                        clickable: true, // titik bisa diklik
                    },
                    slidesPerView: 1, // tampil 1 banner per slide
                });
            });


            // Venobox
            new VenoBox({
                selector: '.venobox',
                numeration: true,
                infinigall: true,
                share: true,
            }); // Swiper untuk tiap mobil
            document.querySelectorAll('.carSwiper').forEach((el) => {
                new Swiper(el, {
                    loop: true,
                    navigation: {
                        nextEl: el.querySelector('.swiper-button-next'),
                        prevEl: el.querySelector('.swiper-button-prev'),
                    }
                });
            });

            // Venobox
            new VenoBox({
                selector: '.venobox',
                numeration: true,
                infinigall: true,
                share: true,
            });
        });
    </script>
@endsection
