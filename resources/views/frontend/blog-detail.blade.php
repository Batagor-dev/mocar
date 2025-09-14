@extends('layouts.users.main')
@section('content')
    <!-- Blog Details Hero Begin -->
    <section class="blog-details-hero spad set-bg" data-setbg="{{ assetx('frontend','img/blog/details/details-hero-bg.jpg') }}">
        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-lg-10">
                    <div class="blog__details__hero__text">
                        <span class="label">{{ \Str::ucfirst(config('app.name')) }}</span>
                        <h2>{{ $article->title }}</h2>
                        <ul>
                            <li><span>By Admin</span>
                            </li>
                            <li><i class="fa fa-calendar-o"></i> <span>{{ to_db($article->published_at) }}</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Blog Details Hero End -->

    <!-- Blog Details Section Begin -->
    <section class="blog-details spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="blog__details__pic">
                        <img src="{{ assetx('storage',$article->thumbnail['large']) }}" alt="Thumbnail {{ $article->title }} {{ config('app.name') }}" class="rounded">
                    </div>
                </div>
            </div>
            <div class="row d-flex justify-content-center">
                <div class="col-lg-8">
                    <div class="blog__details__text">
                        {!! $article->content !!}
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
    <!-- Blog Details Section End -->
@endsection
