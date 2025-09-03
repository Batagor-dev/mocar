@props(['submitLabel','value'])
<x-form-field
    name="permission_group_id"
    label="Pilih Permission Group"
    type="select"
    data-toggle="select2"
    data-toggle-url="{{ route('menu.datapermissiongroup') }}"
    data-toggle-placeholder="Pilih Permission Group"
    data-toggle-old="{{ json_encode([old('permission_group_id', $value->permission_group?->uuid ?? null)]) }}"
/>
<x-form-field
    name="menu_id"
    label="Pilih Menu Induk"
    type="select"
    data-toggle="select2"
    data-toggle-url="{{ route('menu.datamenu') }}"
    data-toggle-placeholder="Pilih Menu Induk"
    data-toggle-old="{{ json_encode([old('menu_id', $value->parent?->uuid ?? null)]) }}"
/>
<x-form-field
    name="menu_group_id"
    label="Pilih Menu Group"
    type="select"
    data-toggle="select2"
    data-toggle-url="{{ route('menu.datamenugroup') }}"
    data-toggle-placeholder="Pilih Menu Group"
    data-toggle-old="{{ json_encode([old('menu_group_id', $value->menu_group?->uuid ?? null)]) }}"
/>
<x-form-field name="nama" label="Nama Menu" type="text" placeholder="Masukkan Nama Menu" :value="$value->nama ?? ''" />
<x-form-field name="route" label="Nama Route" type="text" placeholder="Masukkan Nama Route" :value="$value->route ?? ''" />
<x-form-field name="icon" label="Nama Icon" type="text" placeholder="Masukkan Nama Icon" :value="$value->icon ?? ''" />
<x-form-field name="sort" label="Urutan Menu" type="number" placeholder="Masukkan Urutan Menu" :value="$value->sort ?? ''" />
<x-form-field
    name="status"
    label="Pilih Status"
    type="radio"
    placeholder="Masukkan Status"
    :options="[
        'Active'        => 'Aktif',
        'Non Active'    => 'Non Aktif'
    ]"
    :value="$value->status ?? ''" />

<div class="d-flex justify-content-end gap-2">
    <x-button href="{{ route('menu.index') }}" class="btn-danger">
        Kembali
    </x-button>
    <x-button type="submit" class="btn-primary">
        {{ $submitLabel }}
    </x-button>
</div>
