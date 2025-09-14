@extends('layouts.users.main')
@section('content')
<!-- Car Details Section Begin -->
<section class="car-details">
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
    </div>
    <div class="container">
        <div class="row mt-4">
            <div class="col-12">

                {{-- Info Mobil --}}
                <div class="car__details__text mt-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h3>{{ $car->name }}</h3>
                        <a href="https://wa.me/{{ $car->phone }}?text=Halo,%20saya%20tertarik%20dengan%20mobil%20{{ urlencode($car->name) }}"
                            class="btn btn-success" target="_blank">
                                Hubungi Kami
                        </a>
                    </div>
                    <div class="mb-3">
                        <table>
                            <tr>
                                <th>Tahun</th>
                                <td>:</td>
                                <td>{{ $car->tahun ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>:</td>
                                <td> Rp {{ number_format($car->price ?? 0, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                {{-- Tab deskripsi --}}
                <div class="car__details__tab mt-4">
                    <div class="car__details__tab__info">
                        {!! $car->description !!}
                    </div>
                </div>

                <div class="blog__details__share">
                    <a href="#" class="blog__details__share__item">
                        <i class="fa fa-facebook"></i>
                        <span>Share</span>
                    </a>
                    <a href="#" class="blog__details__share__item twitter">
                        <i class="fa fa-twitter"></i>
                        <span>Share</span>
                    </a>
                    <a href="#" class="blog__details__share__item google">
                        <i class="fa fa-google"></i>
                        <span>Share</span>
                    </a>
                    <a href="#" class="blog__details__share__item linkedin">
                        <i class="fa fa-linkedin"></i>
                        <span>Share</span>
                    </a>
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
