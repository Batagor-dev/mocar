@props(['submitLabel','value'])
<x-form-field
    name="categories[]"
    label="Pilih Kategori Artikel"
    type="select"
    data-toggle="select2"
    data-toggle-multiple="multiple"
    data-toggle-url="{{ route('article.categories') }}"
    data-toggle-placeholder="Pilih Kategori Artikel"
    data-toggle-old="{{ json_encode(old('categories', $value ? ($value->categories ? $value->categories->pluck('uuid')->toArray() : []) : [])) }}"
/>
<x-form-field name="title" label="Judul" type="text" placeholder="Masukkan Judul" :value="$value->title ?? ''" />
<x-form-field name="published_at" label="Tanggal Publish" type="date" placeholder="Masukkan Tanggal Publish" :value="$value->published_at ?? ''" />
<x-form-field name="summary" label="Ringkasan" type="textarea" placeholder="Masukkan Ringkasan" :value="$value->summary ?? ''" />
<x-form-field
    name="tags[]"
    label="Pilih Tag Artikel"
    type="select"
    data-toggle="select2"
    data-toggle-multiple="multiple"
    data-toggle-url="{{ route('article.tags') }}"
    data-toggle-placeholder="Pilih Tag Artikel"
    data-toggle-old="{{ json_encode(old('tags', $value ? ($value->tags ? $value->tags->pluck('uuid')->toArray() : []) : [])) }}"
/>
<x-form-field name="_thumbnail" label="Thumbnail" type="file" placeholder="Masukkan Thumbnail" :value="optional($value)->thumbnail ? optional($value)->thumbnail['large'] : ''" />
<label for="thumbnail-editor" class="form-label">
    Deskripsi
</label>
<div
    id="thumbnail-editor"
    class="form-control @error('content') is-invalid @enderror"
    style="min-height: 300px;max-height: none;height: auto !important;">
    {!! old('content',$value->content ?? '') !!}
</div>
@error('content')
    <span class="text-danger">{{ $message }}</span>
@enderror

<x-form-field name="content" label="Deskripsi" type="hidden" placeholder="Masukkan Deskripsi" />

<div class="d-flex justify-content-end gap-2">
    <x-button href="{{ route('article.index') }}" class="btn-danger">
        Kembali
    </x-button>
    <x-button type="submit" class="btn-primary">
        {{ $submitLabel }}
    </x-button>
</div>

@push('styles')
    <style>
        .ql-editor {
            min-height: 150px;
            height: auto !important;
            overflow-y: hidden;    /* biar ga muncul scrollbar */
        }
    </style>
@endpush

@push('plugin_scripts')
    <script src="{{ assetx('cdn','https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js') }}"></script>
@endpush

@push('plugin_styles')
    <link rel="stylesheet" href="{{ assetx('cdn','https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css') }}" />
@endpush

@push('scripts')
    <script src="{{ assetx('page','article/text-editor.js') }}"></script>
    <script src="{{ assetx('page','article/preview-thumbnail.js') }}"></script>
@endpush
