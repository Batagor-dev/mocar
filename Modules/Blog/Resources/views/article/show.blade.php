@extends('layouts.admin.main')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <img src="{{ assetx('storage',$article->thumbnail['medium']) }}" class="rounded-top-2 img-fluid" alt="image data">

                {{-- <div class="card-body">
                    <div class="align-items-center">

                        <div class="silva-main-sections">
                            <div class="silva-profile-main">
                                <img src="{{ (!is_null($article->author->profile?->getFirstMediaUrl('profiles-photo'))) ? $article->author->profile?->getFirstMediaUrl('profiles-photo') : assetx('template','images/users/user-5.jpg') }}" class="rounded-circle img-fluid avatar-xxl img-thumbnail float-start" alt="image profile">
                            </div>

                            <div class="overflow-hidden ms-md-4 ms-0">
                                <h4 class="m-0 text-dark fs-20 mt-2 mt-md-0">{{ $article->title }}</h4>
                                <div class="row">
                                    <div class="col-12">
                                        <span class="fs-15">Pembuat : {{ $article->author->profile?->first_name.' '.$article->author->profile?->last_name }} </span>
                                    </div>
                                    <div class="col-12">
                                        <span class="fs-15">Tanggal Publish : {{ to_db($article->published_at) }} </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div> --}}
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body pt-0">
                    <ul class="nav nav-underline border-bottom pt-2" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active p-2" id="profile_about_tab" data-bs-toggle="tab" href="#profile_about" role="tab">
                                <span class="d-block d-sm-none"><i class="mdi mdi-information"></i></span>
                                <span class="d-none d-sm-block">Detail</span>
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content text-muted bg-white">
                        <div class="tab-pane active show pt-4" id="profile_about" role="tabpanel">
                            <div class="row">
                                <div class="col-md-8 col-sm-12 mb-4">
                                    <div class="">
                                        <h3 class="text-dark fw-semibold mb-3 text-capitalize">{{ $article->title }}</h3>
                                        <div class="content-wrapper">
                                            {!! $article->content !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12 mb-4 ">
                                    <h5 class="fs-16 text-dark fw-semibold mb-3 text-capitalize">Informasi Artikel</h5>
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <div class="profile-email mb-md-2">
                                                <h6 class="text-uppercase fs-13">Kategori</h6>
                                                <span class="text-primary fs-14">{{ $article->categories()->pluck('title')->join(', ') }}</span>
                                            </div>
                                            <div class="profile-email mb-md-2">
                                                <h6 class="text-uppercase fs-13">Tag</h6>
                                                <span class="text-primary fs-14">{{ $article->tags()->pluck('title')->join(', ') }}</span>
                                            </div>
                                            <div class="profile-email mb-md-2">
                                                <h6 class="text-uppercase fs-13">Tanggal Di Publish</h6>
                                                <span class="text-primary fs-14">{{ to_db($article->published_at) }}</span>
                                            </div>
                                            <div class="profile-email mb-md-2">
                                                <h6 class="text-uppercase fs-13">Author</h6>
                                                <span class="text-primary fs-14">{{ $article->author->profile?->first_name.' '.$article->author->profile?->last_name }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div><!-- end Experience -->

                    </div> <!-- Tab panes -->
                </div>
            </div>
        </div>
    </div>
@endsection
@push('plugin_styles')
    <link rel="stylesheet" href="{{ assetx('page','article/app.css') }}">
@endpush
