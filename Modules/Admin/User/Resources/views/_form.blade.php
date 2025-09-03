@props(['submitLabel','value'])
<x-form-field name="username" label="Username" type="text" placeholder="Masukkan Username" :value="$value->username ?? ''"/>
<x-form-field name="email" label="Email" type="email" placeholder="Masukkan Email" :value="$value->email ?? ''"/>
<x-form-field name="password" label="Password" type="password" placeholder="Masukkan Password" />
<x-form-field name="password_confirmation" label="Confirmation Password" type="password" placeholder="Masukkan Password Konfirmasi" />

<div class="d-flex justify-content-end gap-2">
    <x-button href="{{ route('user.index') }}" class="btn-danger">
        Kembali
    </x-button>
    <x-button type="submit" class="btn-primary">
        {{ $submitLabel }}
    </x-button>
</div>
