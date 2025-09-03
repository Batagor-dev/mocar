@props(['submitLabel','value'])
<x-form-field name="name" label="Peran" type="text" placeholder="Masukkan Peran" :value="$value->name ?? ''" />

<div class="d-flex justify-content-end gap-2">
    <x-button href="{{ route('role.index') }}" class="btn-danger">
        Kembali
    </x-button>
    <x-button type="submit" class="btn-primary">
        {{ $submitLabel }}
    </x-button>
</div>
