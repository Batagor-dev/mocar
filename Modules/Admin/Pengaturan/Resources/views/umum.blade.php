@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('pengaturan-umum.update') }}">
                    @csrf
                    @method('PUT')
                    <x-form-field name="general[app_name]" label="APP NAME" type="text" placeholder="Masukkan APP NAME" :value="$settings->general->app_name" />
                    <x-form-field name="general[app_url]" label="APP URL" type="text" placeholder="Masukkan APP URL" :value="$settings->general->app_url" />
                    <x-form-field name="general[app_locale]" label="APP LOCALE" type="text" placeholder="Masukkan APP LOCALE" :value="$settings->general->app_locale" />
                    <x-form-field name="general[app_timezone]" label="APP TIMEZONE" type="text" placeholder="Masukkan APP TIMEZONE" :value="$settings->general->app_timezone" />
                    <x-form-field name="general[mail_from_address]" label="MAIL FROM ADDRESS" type="text" placeholder="Masukkan MAIL FROM ADDRESS" :value="$settings->general->mail_from_address" />
                    {{-- <x-form-field name="general[site_email]" label="SITE EMAIL" type="email" placeholder="Masukkan SITE EMAIL" :value="$settings->general->site_email" />
                    <x-form-field name="general[facebook_url]" label="FACEBOOK URL" type="email" placeholder="Masukkan FACEBOOK URL" :value="$settings->general->facebook_url" />
                    <x-form-field name="general[site_logo]" label="SITE LOGO" type="file" :value="$settings->general->site_logo" /> --}}
                    <div class="d-flex justify-content-end gap-2">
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
