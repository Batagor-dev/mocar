@props(['submitLabel','value'])
<x-form-field
    name="permission_group_id"
    label="Pilih Permission Group"
    type="select"
    data-toggle="select2"
    data-toggle-url="{{ route('permission.induk') }}"
    data-toggle-placeholder="Pilih Permission Group"
    data-toggle-old="{{ json_encode([old('permission_group_id', $value->permission_group?->uuid ?? null)]) }}"
/>
<x-form-field name="name" label="Permission" type="text" placeholder="Masukkan Permission" :value="$value->name ?? ''" />

<div class="d-flex justify-content-end gap-2">
    <x-button href="{{ route('permission.index') }}" class="btn-danger">
        Kembali
    </x-button>
    <x-button type="submit" class="btn-primary">
        {{ $submitLabel }}
    </x-button>
</div>
