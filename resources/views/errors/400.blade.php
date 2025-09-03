@extends('layouts.error.main',['title' => 'Permintaan Tidak Valid'])

@section('content')
    <div class="col-xl-12 align-self-center">
        <div class="row">
            <!-- col-md-8 -->
            <div class="col-md-4 mx-auto">
                <div class="card p-3 mb-0">
                    <div class="card-body">
                        <div class="text-center">
                            <div class="mb-3 text-center">
                                <a href="index.html" class="auth-logo">
                                    <img src="{{ asset('assets/templates/images/logo-dark.png') }}" alt="logo-dark" class="mx-auto" height="28" />
                                </a>
                            </div>

                            <div class="maintenance-img">
                                <img src="{{ asset('assets/templates/images/svg/404-error.svg') }}" class="img-fluid" alt="coming-soon">
                            </div>

                            <div class="">
                                <h3 class="mt-4 fw-semibold text-dark text-capitalize">Oops!, Permintaan anda tidak valid</h3>
                                <p class="text-dark">Permintaan yang dikirim tidak valid atau tidak dapat diproses. <br> Coba kembali ke halaman utama.</p>
                            </div>

                            <a class="btn btn-primary mt-3 me-1" href="/">Kembali ke halaman utama</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
