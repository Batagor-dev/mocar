@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('permission-group.store') }}">
                    @csrf
                    @include('permissiongroup::_form', ['submitLabel' => 'Simpan','value' => null])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@php
    // ambil old value dari request (misal multi select)
    $oldValues = old('permission_group_id', []); // pastikan ini array, bisa kosong

    // ubah oldValues ke format id/text jika perlu
    $oldValuesFormatted = collect($oldValues)->map(fn($val) => [
        'id' => $val,
        'text' => app(\App\Services\Contracts\PermissionGroupServiceInterface::class)->findPermissionGroupByIdUuid($val)->name
    ])->toArray();

    // pakai old jika ada, kalau tidak pakai default
    $preloadedValues = count($oldValuesFormatted) ? $oldValuesFormatted : '';
@endphp

@push('scripts')
<script>
    window.preloadedSelectedValues = @json($preloadedValues);
</script>
@endpush
