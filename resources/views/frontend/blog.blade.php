@extends('layouts.users.main')
@section('content')

    <!-- Breadcrumb End -->
    <div class="breadcrumb-option set-bg" data-setbg="{{ assetx('frontend','img/breadcrumb-bg.jpg')}}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text">
                        <h2>Latest Blogs</h2>
                        <div class="breadcrumb__links">
                            <a href="./index.html"><i class="fa fa-home"></i> Home</a>
                            <span>Our Blogs</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Begin -->

    <!-- Blog Section Begin -->
    <section class="blog spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <div class="row">
                        @if ($articles->isNotEmpty())
                            @foreach ($articles as $article)
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <div class="blog__item">
                                        <div class="blog__item__pic set-bg" data-setbg="{{ assetx('storage',$article->thumbnail['small'])}}">
                                            <ul>
                                                <li>Admin</li>
                                                <li>{{ to_db($article->published_at) }}</li>
                                            </ul>
                                        </div>
                                        <div class="blog__item__text">
                                            <h5><a href="{{ route('blog-detail',$article->slug) }}">{{ $article->title }}</a></h5>
                                            <p>{!! $article->summary !!}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="col-lg-12">
                                <h3 class="text-center">Kami sedang menyiapkan konten menarik untuk Anda.</h3>
                            </div>
                        @endif
                    </div>
                    <div class="pagination__option">
                        {!! $articles->links() !!}
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-9">
                    <div class="blog__sidebar">
                        <form action="#" class="blog__sidebar__search">
                            <input type="text" placeholder="Search...">
                            <button type="submit"><i class="fa fa-search"></i></button>
                        </form>
                        <div class="blog__sidebar__feature">
                            <h4>Feature News</h4>
                            <div class="blog__sidebar__feature__item">
                                <h6><a href="#">Where To Look For Cheap Brochure</a></h6>
                                <ul>
                                    <li>By Polly Williams</li>
                                    <li>Dec 27, 2018</li>
                                </ul>
                            </div>
                            <div class="blog__sidebar__feature__item">
                                <h6><a href="#">Using Banner Stands To Increase</a></h6>
                                <ul>
                                    <li>By Evelyn Lane</li>
                                    <li>Dec 17, 2018</li>
                                </ul>
                            </div>
                            <div class="blog__sidebar__feature__item">
                                <h6><a href="#">Promotional Advertising Specialty</a></h6>
                                <ul>
                                    <li>By Don Townsend</li>
                                    <li>Dec 22, 2018</li>
                                </ul>
                            </div>
                        </div>
                        <div class="blog__sidebar__categories">
                            <h4>Categories</h4>
                            <ul>
                                <li><a href="#">Creativity</a></li>
                                <li><a href="#">Design</a></li>
                                <li><a href="#">Inspiration</a></li>
                                <li><a href="#">News</a></li>
                            </ul>
                        </div>
                        <div class="blog__sidebar__tag">
                            <h4>Tag</h4>
                            <a href="#">Car Dealer</a>
                            <a href="#">bmw</a>
                            <a href="#">Chevrolet</a>
                            <a href="#">ferrari</a>
                            <a href="#">Honda</a>
                            <a href="#">Hatchback</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Blog Section End -->
@endsection
