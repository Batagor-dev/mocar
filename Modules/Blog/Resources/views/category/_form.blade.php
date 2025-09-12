@props(['submitLabel','value'])
<x-form-field name="title" label="Kategori" type="text" placeholder="Masukkan Kategori" :value="$value->title ?? ''" />
<x-form-field name="description" label="Deskripsi" type="textarea" placeholder="Masukkan Deskripsi" :value="$value->description ?? ''" />

<div class="d-flex justify-content-end gap-2">
    <x-button href="{{ route('article-category.index') }}" class="btn-danger">
        Kembali
    </x-button>
    <x-button type="submit" class="btn-primary">
        {{ $submitLabel }}
    </x-button>
</div>
