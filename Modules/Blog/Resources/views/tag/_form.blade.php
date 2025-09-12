@props(['submitLabel','value'])
<x-form-field name="title" label="Tag" type="text" placeholder="Masukkan Tag" :value="$value->title ?? ''" />

<div class="d-flex justify-content-end gap-2">
    <x-button href="{{ route('article-tag.index') }}" class="btn-danger">
        Kembali
    </x-button>
    <x-button type="submit" class="btn-primary">
        {{ $submitLabel }}
    </x-button>
</div>
