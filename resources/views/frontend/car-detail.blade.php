@extends('layouts.users.main')
@section('content')
<!-- Car Details Section Begin -->
<section class="car-details spad">
    <div class="container-fluid px-0"> {{-- full width --}}
        <div class="row no-gutters">
            <div class="col-12">

                {{-- Swiper banner --}}
                <div class="car__details__pic position-relative">
                    <div class="swiper carSwiper">
                        <div class="swiper-wrapper">
                            @php
                                $images = $car->images ? json_decode($car->images, true) : [];
                            @endphp
                            @forelse($images as $img)
                                <div class="swiper-slide">
                                    <img src="{{ asset('storage/' . $img['large']) }}" class="w-100"
                                         style="height: 500px; object-fit: cover;" alt="{{ $car->name }}">
                                </div>
                            @empty
                                <div class="swiper-slide">
                                    <img src="{{ assetx('frontend', 'img/no-image.png') }}" class="w-100"
                                         style="height: 500px; object-fit: cover;" alt="no image">
                                </div>
                            @endforelse
                        </div>

                        <!-- tombol navigasi -->
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>

            </div>
        </div>

        <div class="row mt-4">
            <div class="col-lg-9 offset-lg-1">

                {{-- Info Mobil --}}
                <div class="car__details__text mt-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h3>{{ $car->name }}</h3>
                        <span class="car-price h4 text-primary">
                            Rp {{ number_format($car->price ?? 0, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="mb-3">
                        <strong>Tahun:</strong> {{ $car->tahun ?? '-' }}
                    </div>
                    <a href="https://wa.me/{{ $car->phone }}?text=Halo,%20saya%20tertarik%20dengan%20mobil%20{{ urlencode($car->name) }}" 
                       class="btn btn-success" target="_blank">
                        Hubungi Kami
                    </a>
                </div>

                {{-- Tab deskripsi --}}
                <div class="car__details__tab mt-4">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#tabs-1" role="tab">
                                Vehicle Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tabs-2" role="tab">
                                Deskripsi Lengkap
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content p-3 border border-top-0 rounded-bottom">
                        <div class="tab-pane active" id="tabs-1" role="tabpanel">
                            <div class="car__details__tab__info">
                                {!! $car->excerpt ?? '-' !!}
                            </div>
                        </div>
                        <div class="tab-pane" id="tabs-2" role="tabpanel">
                            <div class="car__details__tab__info">
                                {!! $car->description !!}
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
<!-- Car Details Section End -->

<script>
document.addEventListener("DOMContentLoaded", function() {
    var swiper = new Swiper(".carSwiper", {
        loop: true,
        slidesPerView: 1,
        spaceBetween: 10,
        autoplay: {
            delay: 2000,      // 2000ms = 2 detik
            disableOnInteraction: false, // tetap autoplay meski user swipe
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
});
</script>
@endsection
