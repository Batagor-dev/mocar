@props([
    'name',
    'label'  => '',
    'type'   => 'text',
    'value'  => null,
    'options'=> [],
])

@php
    // old() value untuk semua tipe
    $old = old($name, $value ?? '');
    $error = $errors->first($name);
@endphp

<div class="mb-3">
    {{-- LABEL (kecuali checkbox/radio) --}}
    <label for="{{ $name }}" class="form-label" @if($type == 'hidden') style="display: none;" @endif>
        {{ $label ?: ucfirst(str_replace('_',' ',$name)) }}
    </label>

    @switch($type)
        {{-- INPUT TEXT, EMAIL, NUMBER, PASSWORD --}}
        @case('text')
        @case('email')
        @case('number')
        @case('password')
        @case('file')
        @case('date')
        @case('hidden')
            <input
                type="{{ $type }}"
                id="{{ $name }}"
                name="{{ $name }}"
                value="{{ $old }}"
                class="form-control {{ $error ? 'is-invalid' : '' }}"
                {{ $attributes }}
            />
            @if ($type == 'file' && $old)
                <div class="mt-2">
                    <img src="{{ assetx('storage',$old) }}" alt="Thumbnail" class="img-fluid" style="max-width: 100px;">
                </div>
            @endif
            @break

        {{-- TEXTAREA --}}
        @case('textarea')
            <textarea
                id="{{ $name }}"
                name="{{ $name }}"
                class="form-control {{ $error ? 'is-invalid' : '' }}"
                {{ $attributes }}
            >{{ $old }}</textarea>
            @break

        {{-- SELECT --}}
        @case('select')
            <select
                id="{{ $name }}"
                name="{{ $name }}"
                class="form-select {{ $error ? 'is-invalid' : '' }}"
                {{ $attributes }}
            >
                @foreach($options as $key => $text)
                    <option value="{{ $key }}" {{ (string)$key === (string)$old ? 'selected' : '' }}>
                        {{ $text }}
                    </option>
                @endforeach
            </select>
            @break

        {{-- CHECKBOX --}}
        @case('checkbox')
            <div class="form-check">
                <input
                    type="checkbox"
                    id="{{ $name }}"
                    name="{{ $name }}"
                    value="1"
                    class="form-check-input {{ $error ? 'is-invalid' : '' }}"
                    {{ $old ? 'checked' : '' }}
                    {{ $attributes }}
                />
                <label class="form-check-label" for="{{ $name }}">
                    {{ $label ?: ucfirst(str_replace('_',' ',$name)) }}
                </label>
            </div>
            @break

        {{-- RADIO --}}
        @case('radio')
            @foreach($options as $key => $text)
                <div class="form-check">
                    <input
                        type="radio"
                        id="{{ $name }}_{{ $loop->index }}"
                        name="{{ $name }}"
                        value="{{ $key }}"
                        class="form-check-input {{ $error ? 'is-invalid' : '' }}"
                        {{ (string)$key === (string)$old ? 'checked' : '' }}
                        {{ $attributes }}
                    />
                    <label class="form-check-label" for="{{ $name }}_{{ $loop->index }}">
                        {{ $text }}
                    </label>
                </div>
            @endforeach
            @break
    @endswitch

    {{-- PESAN ERROR BOOTSTRAP 5 --}}
    @if($error)
        <div class="invalid-feedback d-block">{{ $error }}</div>
    @endif
</div>

@once
@push('plugin_styles')
<link href="{{ assetx('cdn','https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css') }}" rel="stylesheet" />
@endpush
@endonce

@once
@push('plugin_scripts')
<script src="{{ assetx('cdn','https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js') }}"></script>
@endpush
@endonce

@once
@push('scripts')
<script src="{{ assetx('component','js/select2.js') }}"></script>
@endpush
@endonce
