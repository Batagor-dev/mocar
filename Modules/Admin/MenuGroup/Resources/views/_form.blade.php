@props(['submitLabel','value'])
<x-form-field name="name" label="Menu Group" type="text" placeholder="Masukkan Menu Group" :value="$value->name ?? ''" />

<div class="d-flex justify-content-end gap-2">
    <x-button href="{{ route('menu-group.index') }}" class="btn-danger">
        Kembali
    </x-button>
    <x-button type="submit" class="btn-primary">
        {{ $submitLabel }}
    </x-button>
</div>
