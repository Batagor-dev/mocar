@php
    use Diglactic\Breadcrumbs\Breadcrumbs;
    $breadcrumbs = Breadcrumbs::generate();
    $lastBreadcrumb = $breadcrumbs->last();
@endphp

@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $lastBreadcrumb?->title ?? 'Edit Banner' }}</h5>
            </div><!-- end card header -->

            <div class="card-body">
                <form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    @csrf
                    @method('PUT')

                    {{-- Name --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Banner <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               maxlength="50" required 
                               value="{{ old('name', $banner_data->name) }}">
                        <div class="invalid-feedback">Nama banner wajib diisi (maksimal 50 karakter).</div>
                        @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="mb-3">
                        <label for="phone" class="form-label">Nomor WhatsApp</label>
                        <input type="text" name="phone" id="phone" 
                               class="form-control @error('phone') is-invalid @enderror" 
                               maxlength="15" 
                               value="{{ old('phone', $banner_data->phone) }}" 
                               placeholder="Contoh: 628123456789">
                        <div class="invalid-feedback">Nomor WhatsApp harus diawali 62.</div>
                        @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    {{-- Link --}}
                    <div class="mb-3">
                        <label for="link" class="form-label">Link (opsional)</label>
                        <input type="url" name="link" id="link" 
                               class="form-control @error('link') is-invalid @enderror" 
                               maxlength="255" 
                               value="{{ old('link', $banner_data->link) }}" 
                               placeholder="https://example.com">
                        <div class="invalid-feedback">Link tidak valid.</div>
                        @error('link') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    {{-- Photo --}}
                    <div class="mb-3">
                        <label for="photo" class="form-label">Foto Banner 
                            @if(!$banner_data->photo)<span class="text-danger">*</span>@endif
                        </label>
                        <input type="file" name="photo" id="photo" 
                               class="form-control @error('photo') is-invalid @enderror" 
                               accept="image/*" 
                               @if(!$banner_data->photo) required @endif>
                        <div class="form-text text-muted">
                            Disarankan menggunakan rasio 1920 X 1080 px untuk tampilan optimal.
                        </div>
                        <div class="invalid-feedback">Foto banner wajib diupload.</div>
                        @error('photo') <div class="text-danger small">{{ $message }}</div> @enderror

                        @if($banner_data->photo)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $banner_data->photo) }}" alt="Foto Banner" width="200">
                            </div>
                        @endif
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <x-button href="{{ route('banner.index') }}" class="btn-danger">
                            Kembali
                        </x-button>
                        <x-button type="submit" class="btn-primary">
                            Simpan
                        </x-button>
                    </div>
                </form>
            </div> <!-- end card-body -->
        </div> <!-- end card-->
    </div> <!-- end col -->
</div>
@endsection
