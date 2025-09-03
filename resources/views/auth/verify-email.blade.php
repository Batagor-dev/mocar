@extends('layouts.auth.main',['title' => 'Verifikasi Email'])

@section('content')
    <div class="row align-items-center g-0">

        <div class="col-xl-5">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="card p-3 mb-0">
                        <div class="card-body">

                            <div class="mb-0 border-0 p-md-5 p-lg-0 p-4">
                                <div class="mb-4 p-0 text-center">
                                    <a href="{{ route('home') }}" class="auth-logo">
                                        <img src="{{ asset('assets/templates/images/logo-dark.png') }}" alt="logo-dark" class="mx-auto" height="28" />
                                    </a>
                                </div>

                                <div class="auth-title-section mb-3 text-center">
                                    <h3 class="text-dark fs-20 fw-medium mb-2">Verifikasi Alamat Email</h3>
                                    <p class="text-dark text-capitalize fs-14 mb-0">Kami telah mengirimkan link verifikasi ke email Anda. Silakan periksa kotak masuk atau folder spam untuk mengaktifkan akun.</p>
                                </div>

                                @if (session('status') == 'verification-link-sent')
                                    <div class="alert alert-success" role="alert">
                                        {{ __('A fresh verification link has been sent to your email address.') }}
                                    </div>
                                @endif

                                <div class="pt-0">
                                    <form action="{{ route('verification.send') }}" class="my-4" method="POST">
                                        @csrf

                                        <div class="form-group mb-0 row">
                                            <div class="col-12">
                                                <div class="d-grid">
                                                    <button class="btn btn-primary" type="submit">{{ __('click here to request another') }}</button>
                                                </div>
                                            </div>
                                        </div>

                                    </form>

                                    <div class="text-center text-muted mb-4">
                                        <p class="mb-0">You want to check another account ?<a class='text-primary ms-2 fw-medium' href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></p>
                                    </div>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>

                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-xl-7">
            <div class="account-page-bg p-md-5 p-4">
                <div class="text-center">
                    <div class="auth-image">
                        <img src="{{ asset('assets/templates/images/auth-images.svg') }}" class="mx-auto img-fluid"  alt="images">
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
