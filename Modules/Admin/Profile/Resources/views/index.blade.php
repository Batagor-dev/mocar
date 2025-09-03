@extends('layouts.admin.main')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <img src="{{ assetx('template','images/small/user-image.jpg') }}" class="rounded-top-2 img-fluid" alt="image data">

                <div class="card-body">
                    <div class="align-items-center">

                        <div class="silva-main-sections">
                            <div class="silva-profile-main">
                                <img id="profileImage" src="{{ $user->profile?->getFirstMediaUrl('profiles-photo') }}" class="rounded-circle img-fluid avatar-xxl img-thumbnail float-start" alt="image profile" style="cursor: pointer;">

                                <span id="cameraButton" class="sil-profile_main-pic-change img-thumbnail">
                                    <i class="mdi mdi-camera text-white"></i>
                                </span>
                            </div>

                            <div class="overflow-hidden ms-md-4 ms-0">
                                <h4 class="m-0 text-dark fs-20 mt-2 mt-md-0">{{ $user->profile?->first_name .' '. $user->profile?->last_name }}</h4>
                                <p class="my-1 text-muted fs-16">{{ $user->username }}</p>
                                <div class="row">
                                    <div class="col-12">
                                        <span class="fs-15">Jenis Kelamin : {{ $user->profile?->gender }} </span>
                                    </div>
                                    <div class="col-12">
                                        <span class="fs-15">Role : {{ $user->getRoleNames()->join(', ') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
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
                                <span class="d-none d-sm-block">Tentang</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link p-2" id="setting_tab" data-bs-toggle="tab" href="#profile_setting" role="tab">
                                <span class="d-block d-sm-none"><i class="mdi mdi-information"></i></span>
                                <span class="d-none d-sm-block">Pengaturan Profile</span>
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content text-muted bg-white">
                        <div class="tab-pane active show pt-4" id="profile_about" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6 col-sm-12 mb-4">
                                    <div class="">
                                        <h5 class="fs-16 text-dark fw-semibold mb-3 text-capitalize">Tentang Saya</h5>
                                        <p>{{ $user->profile?->bio }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 col-12 mb-4">
                                    <h5 class="fs-16 text-dark fw-semibold mb-3 text-capitalize">Informasi Diri Sendiri</h5>
                                    <div class="row">

                                        <div class="col-12 mb-3">
                                            <div class="profile-email mb-md-2">
                                                <h6 class="text-uppercase fs-13">Tanggal Lahir</h6>
                                                <span class="text-primary fs-14">{{ to_db($user->profile?->dob) }}</span>
                                            </div>
                                        </div>

                                        <div class="col-12 mb-3">
                                            <div class="profile-email mb-md-2">
                                                <h6 class="text-uppercase fs-13">Tempat Lahir</h6>
                                                <span class="text-primary fs-14">{{ $user->profile?->pob }}</span>
                                            </div>
                                        </div>

                                        <div class="col-12 mb-3">
                                            <div class="profile-email mb-md-2">
                                                <h6 class="text-uppercase fs-13">No. Telepon</h6>
                                                <span class="text-primary fs-14">{{ $user->profile?->phone }}</span>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-md-3 col-sm-6 col-12 mb-4">
                                    <h5 class="fs-16 text-dark fw-semibold mb-3 text-capitalize">Kontak </h5>

                                    <div class="row">

                                        <div class="col-12 mb-3">
                                            <div class="profile-email mb-md-2">
                                                <h6 class="text-uppercase fs-13">Alamat Email</h6>
                                                <a href="#" class="text-primary fs-14 text-decoration-underline">{{ $user->email }}</a>
                                            </div>
                                        </div>

                                        <div class="col-12 mb-3">
                                            <div class="profile-email">
                                                <h6 class="text-uppercase fs-13">Sosial Media</h6>
                                                <ul class="social-list list-inline mt-0 mb-0">
                                                    <li class="list-inline-item">
                                                        <a href="javascript: void(0);" class="social-item border-primary text-primary justify-content-center align-content-center"><i class="mdi mdi-facebook fs-14"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="javascript: void(0);" class="social-item border-danger text-danger justify-content-center align-content-center"><i class="mdi mdi-google fs-14"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="javascript: void(0);" class="social-item border-info text-info justify-content-center align-content-center"><i class="mdi mdi-twitter fs-14"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="javascript: void(0);" class="social-item border-secondary text-secondary justify-content-center align-content-center"><i class="mdi mdi-github fs-14"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <div class="profile-email">
                                                <h6 class="text-uppercase fs-13">Alamat</h6>
                                                <a href="#" class="fs-14">Melbourne, Australia</a>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div><!-- end Experience -->

                        <div class="tab-pane pt-4" id="profile_setting" role="tabpanel">
                            <div class="row">

                                <div class="row">
                                    <div class="col-lg-6 col-xl-6">
                                        <div class="card border">

                                            <div class="card-header">
                                                <div class="row align-items-center">
                                                    <div class="col">
                                                        <h4 class="card-title mb-0">Personal Information</h4>
                                                    </div><!--end col-->
                                                </div>
                                            </div>

                                            <div class="card-body">
                                                <form action="{{ $action }}" method="post">
                                                    @csrf
                                                    <x-form-field
                                                        name="username"
                                                        label="Username"
                                                        type="text"
                                                        placeholder="Masukkan Username"
                                                        :value="$user->username ?? ''"/>

                                                    <x-form-field
                                                        name="first_name"
                                                        label="First Name"
                                                        type="text"
                                                        placeholder="Masukkan First Name"
                                                        :value="$user->profile?->first_name ?? ''"/>

                                                    <x-form-field
                                                        name="last_name"
                                                        label="Last Name"
                                                        type="text"
                                                        placeholder="Masukkan Last Name"
                                                        :value="$user->profile?->last_name ?? ''"/>

                                                    <x-form-field
                                                        name="gender"
                                                        label="Pilih Jenis Kelamin"
                                                        type="radio"
                                                        placeholder="Masukkan Jenis Kelamin"
                                                        :value="$user->profile?->gender ?? ''"
                                                        :options="[
                                                            'Laki-Laki'         => 'Laki-Laki',
                                                            'Perempuan'         => 'Perempuan',
                                                            'Tidak Disebutkan'  => 'Tidak Disebutkan'
                                                        ]"/>

                                                    <x-form-field
                                                        name="phone"
                                                        label="Phone"
                                                        type="text"
                                                        placeholder="Masukkan Phone"
                                                        :value="$user->profile?->phone ?? ''"/>

                                                    <x-form-field
                                                        name="email"
                                                        label="Email Address"
                                                        type="text"
                                                        placeholder="Masukkan Email Address"
                                                        :value="$user->email ?? ''"/>

                                                    <x-form-field
                                                        name="pob"
                                                        label="Place Of Birth"
                                                        type="text"
                                                        placeholder="Masukkan Place Of Birth"
                                                        :value="$user->profile?->pob ?? ''"/>

                                                    <x-form-field
                                                        name="dob"
                                                        label="Date Of Birth"
                                                        type="date"
                                                        placeholder="Masukkan Date Of Birth"
                                                        :value="$user->profile?->dob ?? ''"/>

                                                    <x-form-field
                                                        name="bio"
                                                        label="Bio"
                                                        type="textarea"
                                                        placeholder="Masukkan Bio"
                                                        :value="$user->profile?->bio ?? ''"/>

                                                    <div class="form-group row">
                                                        <div class="col-lg-12 col-xl-12">
                                                            {{-- <button type="button" class="btn btn-danger">Cancel</button> --}}
                                                            <button type="submit" class="btn btn-primary mb-2 mb-md-0">Save</button>
                                                        </div>
                                                    </div>

                                                </form>

                                            </div><!--end card-body-->
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-xl-6">
                                        <div class="card border mb-0">

                                            <div class="card-header">
                                                <div class="row align-items-center">
                                                    <div class="col">
                                                        <h4 class="card-title mb-0">Change Password</h4>
                                                    </div><!--end col-->
                                                </div>
                                            </div>

                                            <div class="card-body mb-0">
                                                <form action="{{ $action_password }}" method="post">
                                                    @csrf
                                                    @method('PUT')
                                                    <x-form-field
                                                        name="current_password"
                                                        label="Current Password"
                                                        type="password"
                                                        placeholder="Masukkan Current Password"/>

                                                    <x-form-field
                                                        name="password"
                                                        label="Password"
                                                        type="password"
                                                        placeholder="Masukkan Password"/>

                                                    <x-form-field
                                                        name="password_confirmation"
                                                        label="password"
                                                        type="password"
                                                        placeholder="Masukkan Password Confirmation"/>

                                                    <div class="form-group row">
                                                        <div class="col-lg-12 col-xl-12">
                                                            {{-- <button type="button" class="btn btn-danger">Cancel</button> --}}
                                                            <button type="submit" class="btn btn-primary mb-2 mb-md-0">Change Password</button>
                                                        </div>
                                                    </div>
                                                </form>

                                            </div><!--end card-body-->
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div> <!-- end education -->

                    </div> <!-- Tab panes -->
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadModalLabel">Ganti Foto Profil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
            <div class="modal-body">
                <form action="{{ $action_photo }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="formFile" class="form-label">Pilih foto baru</label>
                        <input class="form-control" type="file" name="photo" id="formFile">
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-12 col-xl-12">
                            {{-- <button type="button" class="btn btn-danger">Cancel</button> --}}
                            <button type="submit" class="btn btn-primary mb-2 mb-md-0">Save</button>
                        </div>
                    </div>
                </form>
            </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ assetx('page','profile/upload-photo.js') }}"></script>
@endpush
