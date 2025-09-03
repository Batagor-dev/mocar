@extends('layouts.auth.main',['title' => 'Masuk Akun'])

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
                                    <h3 class="text-dark fs-20 fw-medium mb-2">Masuk ke Akun Anda</h3>
                                    <p class="text-dark text-capitalize fs-14 mb-0">Gunakan email/username dan kata sandi yang sudah terdaftar untuk masuk ke dalam sistem.</p>
                                </div>

                                @if (session('status'))
                                    <div class="alert alert-success">
                                        {{ session('status') }}
                                    </div>
                                @endif


                                @if (session('info'))
                                    <div class="alert alert-info">
                                        {{ session('info') }}
                                    </div>
                                @endif

                                <div class="pt-0">
                                    <form action="{{ route('login.store') }}" class="my-4" method="POST">
                                        @csrf
                                        <div class="form-group mb-3">
                                            <label for="emailaddress" class="form-label">Username or Email address</label>
                                            <input class="form-control @error('email') is-invalid @enderror" type="text" name="email" id="emailaddress" required="" value="{{ old('email') }}" placeholder="Enter your email">
                                            @error('email')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <div class="form-group mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <input class="form-control @error('password') is-invalid @enderror" type="password" name="password" required="" id="password" placeholder="Enter your password">
                                            @error('password')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <div class="form-group d-flex mb-3">
                                            <div class="col-sm-6">
                                                <div class="form-check">
                                                    <input type="checkbox" name="password_confirmation" class="form-check-input" id="checkbox-signin" checked>
                                                    <label class="form-check-label" for="checkbox-signin">Remember me</label>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 text-end">
                                                <a class='text-muted fs-14' href='{{ route('password.request') }}'>Forgot password?</a>
                                            </div>
                                        </div>

                                        <div class="form-group mb-0 row">
                                            <div class="col-12">
                                                <div class="d-grid">
                                                    <button class="btn btn-primary" type="submit"> Log In </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>

                                    <div class="text-center text-muted mb-4">
                                        <p class="mb-0">Don't have an account ?<a class='text-primary ms-2 fw-medium' href='{{ route('register') }}'>Sign up</a></p>
                                    </div>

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
