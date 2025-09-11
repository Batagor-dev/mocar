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
                <h5 class="card-title mb-0">{{ $lastBreadcrumb?->title ?? 'Form Edit Merek' }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ $action }}" method="POST" class="needs-validation" novalidate>
                    @csrf
                    @method('PUT')
                    
                    {{-- Name --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Merek <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               maxlength="50" required value="{{ old('name', $merek_data->name) }}">
                        <div class="invalid-feedback">Nama merek wajib diisi (maksimal 50 karakter).</div>
                        @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <x-button href="{{ route('merek.index') }}" class="btn-danger">
                            Kembali
                        </x-button>
                        <x-button type="submit" class="btn-primary">
                            Update
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
