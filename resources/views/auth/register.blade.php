@extends('layouts.auth.main',['title' => 'Daftar Akun Baru'])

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
                                    <h3 class="text-dark fs-20 fw-medium mb-2">Buat Akun Baru</h3>
                                    <p class="text-dark text-capitalize fs-14 mb-0">Daftar sekarang untuk mulai menggunakan layanan kami. Isi data Anda dengan benar untuk melanjutkan.</p>
                                </div>

                                <div class="pt-0">
                                    <form action="{{ route('register.store') }}" class="my-4" method="POST">
                                        @csrf
                                        <div class="form-group mb-3">
                                            <label for="first_name" class="form-label">First Name</label>
                                            <input class="form-control @error('first_name') is-invalid @enderror" name="first_name" type="text" id="first_name" required="" value="{{ old('first_name') }}" placeholder="Enter your First Name">
                                            @error('first_name')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <div class="form-group mb-3">
                                            <label for="last_name" class="form-label">Last Name</label>
                                            <input class="form-control @error('last_name') is-invalid @enderror" name="last_name" type="text" id="last_name" required="" value="{{ old('last_name') }}" placeholder="Enter your Last Name">
                                            @error('last_name')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <div class="form-group mb-3">
                                            <label for="username" class="form-label">Username</label>
                                            <input class="form-control @error('username') is-invalid @enderror" name="username" type="text" id="username" required="" value="{{ old('username') }}" placeholder="Enter your Username">
                                            @error('username')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <div class="form-group mb-3">
                                            <label for="emailaddress" class="form-label">Email address</label>
                                            <input class="form-control @error('email') is-invalid @enderror" name="email" type="email" id="emailaddress" required="" value="{{ old('email') }}" placeholder="Enter your email">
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

                                        {{-- <div class="form-group d-flex mb-3">
                                            <div class="col-12">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" id="checkbox-signin">
                                                    <label class="form-check-label" for="checkbox-signin">I agree to the <a href="#" class="text-primary fw-medium"> Terms and Conditions</a></label>
                                                </div>
                                            </div><!--end col-->
                                        </div> --}}

                                        <div class="form-group mb-0 row">
                                            <div class="col-12">
                                                <div class="d-grid">
                                                    <button class="btn btn-primary" type="submit"> Register</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>

                                    <div class="text-center text-muted mb-4">
                                        <p class="mb-0">Already have an account ?<a class='text-primary ms-2 fw-medium' href='{{ route('login') }}'>Login here</a></p>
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
