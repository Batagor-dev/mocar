@extends('layouts.auth.main',['title' => 'Atur Ulang Kata Sandi'])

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
                                    <h3 class="text-dark fs-20 fw-medium mb-2">Atur Ulang Kata Sandi</h3>
                                    <p class="text-dark text-capitalize fs-14 mb-0">Masukkan kata sandi baru Anda dan konfirmasi untuk mengganti kata sandi lama.</p>
                                </div>

                                <div class="pt-0">
                                    <form action="{{ route('password.update') }}" class="my-4" method="POST">
                                        @csrf
                                        <input type="hidden" name="token" value="{{ $request->route('token') }}">
                                        <div class="form-group mb-3">
                                            <label for="emailaddress" class="form-label">Email address</label>
                                            <input class="form-control @error('email') is-invalid @enderror" name="email" type="email" id="emailaddress" required="" value="{{ $request->input('email') }}" placeholder="Enter your email">
                                            @error('email')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <div class="form-group mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <input class="form-control @error('password') is-invalid @enderror" name="password" type="password" required="" id="password" placeholder="Enter your password">
                                            @error('password')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <div class="form-group mb-3">
                                            <label for="password_confirmation" class="form-label">Password Confirmation</label>
                                            <input class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation" type="password" required="" id="password" placeholder="Enter your password confirmation">
                                            @error('password_confirmation')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <div class="form-group mb-0 row">
                                            <div class="col-12">
                                                <div class="d-grid">
                                                    <button class="btn btn-primary" type="submit"> Reset Password</button>
                                                </div>
                                            </div>
                                        </div>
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
