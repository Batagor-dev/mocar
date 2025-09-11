@php
    use Diglactic\Breadcrumbs\Breadcrumbs;
    $breadcrumbs = Breadcrumbs::generate();
    $lastBreadcrumb = $breadcrumbs->last();
@endphp

@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $lastBreadcrumb?->title ?? 'Edit Mobil' }}</h5>
            </div>
            <div class="card-body">
                <form id="carForm" action="{{ $action }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Nama Mobil --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Mobil <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" maxlength="50"
                               class="form-control @error('name') is-invalid @enderror"
                               required value="{{ old('name', $car_data->name) }}">
                        @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    {{-- Phone / WA --}}
                    <div class="mb-3">
                        <label for="phone" class="form-label">Nomor WhatsApp</label>
                        <input type="text" name="phone" id="phone" maxlength="15"
                               class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $car_data->phone) }}" placeholder="628123456789">
                        @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    {{-- Merek --}}
                    <div class="mb-3">
                        <label for="merek_id" class="form-label">Merek <span class="text-danger">*</span></label>
                        <select name="merek_id" id="merek_id" class="form-control select2" required>
                            <option value="">-- pilih --</option>
                            @foreach($mereks as $m)
                                <option value="{{ $m->id }}" {{ old('merek_id', $car_data->merek_id) == $m->id ? 'selected' : '' }}>
                                    {{ $m->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('merek_id') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    {{-- Type --}}
                    <div class="mb-3">
                        <label for="type_id" class="form-label">Tipe <span class="text-danger">*</span></label>
                        <select name="type_id" id="type_id" class="form-control select2" required>
                            <option value="">-- pilih --</option>
                            @foreach($types as $t)
                                <option value="{{ $t->id }}" {{ old('type_id', $car_data->type_id) == $t->id ? 'selected' : '' }}>
                                    {{ $t->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('type_id') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    {{-- Tahun --}}
                    <div class="mb-3">
                        <label for="tahun" class="form-label">Tahun <span class="text-danger">*</span></label>
                        <input type="text" name="tahun" id="tahun" maxlength="4"
                               class="form-control @error('tahun') is-invalid @enderror"
                               value="{{ old('tahun', $car_data->tahun) }}" placeholder="2023" required>
                        @error('tahun') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    {{-- Harga --}}
                    <div class="mb-3">
                        <label for="price" class="form-label">Harga Mobil <span class="text-danger">*</span></label>
                        <input type="text" name="price" id="price"
                            class="form-control @error('price') is-invalid @enderror"
                            value="{{ old('price', number_format($car_data->price,0,',','.')) }}"
                            placeholder="250.000.000" required>
                        @error('price') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <div id="editor" style="height: 200px; border:1px solid #ced4da; border-radius: .375rem;"></div>
                        <input type="hidden" name="description" id="description" value="{{ old('description', $car_data->description) }}">
                        @error('description') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    {{-- Keywords --}}
                    <div class="mb-3">
                        <label for="keywords" class="form-label">Keywords <span class="text-danger">*</span></label>
                        <input type="text" name="keywords" id="keywords" class="form-control"
                               value="{{ old('keywords', $car_data->keywords) }}" required>
                        @error('keywords') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    {{-- Excerpt --}}
                    <div class="mb-3">
                        <label for="excerpt" class="form-label">Excerpt <span class="text-danger">*</span></label>
                        <input type="text" name="excerpt" id="excerpt" maxlength="160"
                               class="form-control @error('excerpt') is-invalid @enderror"
                               value="{{ old('excerpt', $car_data->excerpt) }}" required>
                        @error('excerpt') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    {{-- Images (Dropzone) --}}
                    <div class="mb-3">
                        <label class="form-label">Foto Mobil <span class="text-danger">*</span></label>
                        <div class="dropzone" id="car-dropzone"></div>
                        @error('images') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <x-button href="{{ route('car.index') }}" class="btn-danger">Kembali</x-button>
                        <x-button type="submit" class="btn-primary">Simpan</x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('plugin_styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css"/>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
@endpush

@push('plugin_scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>

<script>
Dropzone.autoDiscover = false;

const existingImages = @json($car_data->images ? json_decode($car_data->images, true) : []);

const carDropzone = new Dropzone("#car-dropzone", {
    url: "{{ route('car.upload') }}",
    maxFiles: 7,
    maxFilesize: 2,
    acceptedFiles: 'image/*',
    addRemoveLinks: true,
    headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
    init: function() {
        let dz = this;
        existingImages.forEach(function(img) {
            let mockFile = { name: img['medium'].split('/').pop(), size: 123456, _input: null };
            dz.emit("addedfile", mockFile);
            dz.emit("thumbnail", mockFile, "{{ asset('storage') }}/" + img['medium']);
            dz.emit("complete", mockFile);

            let input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'images[]';
            input.value = img['large'];
            document.querySelector('#carForm').appendChild(input);
            mockFile._input = input;
        });
    },
    success: function(file, response) {
        let input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'images[]';
        input.value = response.path;
        document.querySelector('#carForm').appendChild(input);
        file._input = input;
    },
    removedfile: function(file) {
        if (file._input) file._input.remove();
        if (file.previewElement && file.previewElement.parentNode) file.previewElement.parentNode.removeChild(file.previewElement);
    }
});
</script>
@endpush

@push('scripts')
<script>
$(document).ready(function () {
    // Select2
    $('.select2').select2({ placeholder: '-- pilih --', allowClear: true, width: '100%' });

    // Format harga otomatis
    $('#price').on('input', function() {
        let value = this.value.replace(/\D/g, '');
        this.value = value ? new Intl.NumberFormat('id-ID').format(value) : '';
    });

    // Quill Editor
    var quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Masukkan deskripsi mobil...',
        modules: { toolbar: [['bold','italic','underline','strike'],['link','image'],[{ 'list':'ordered'},{ 'list':'bullet'}],['clean']] }
    });
    let initialContent = @json(old('description', $car_data->description ?? ''));
    if(initialContent) quill.clipboard.dangerouslyPasteHTML(initialContent);
    quill.on('text-change', function() { $('#description').val(quill.root.innerHTML); });

    // Tagify
    var keywordsInput = document.querySelector('#keywords');
    var tagify = new Tagify(keywordsInput);
    @php $oldKeywords = old('keywords', $car_data->keywords ?? ''); @endphp
    tagify.addTags(@json(explode(',', $oldKeywords)));
});
</script>
@endpush
