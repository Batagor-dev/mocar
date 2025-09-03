@props(['submitLabel','value'])
<x-form-field
    name="permission_group_id"
    label="Pilih Parent Permission Group"
    type="select"
    data-toggle="select2"
    data-toggle-url="{{ route('permission-group.induk') }}"
    data-toggle-placeholder="Pilih Parent Permission Group"
    data-toggle-old="{{ json_encode([old('permission_group_id', $value->parent?->uuid ?? null)]) }}"
/>
<x-form-field name="name" label="Permission Group" type="text" placeholder="Masukkan Permission Group" :value="$value->name ?? ''" />

<div class="d-flex justify-content-end gap-2">
    <x-button href="{{ route('permission-group.index') }}" class="btn-danger">
        Kembali
    </x-button>
    <x-button type="submit" class="btn-primary">
        {{ $submitLabel }}
    </x-button>
</div>
