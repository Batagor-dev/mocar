@extends('layouts.admin.main')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-end mb-3">
                @can('Menu Group Create')
                    <x-button href="{{ route('menu-group.create') }}" class="btn-primary">
                        Tambah Data
                    </x-button>
                @endcan
            </div>
        </div>
    </div>
    <x-data-table
        id="menuGroupTable"
        ajaxUrl="{{ route('menu-group.datatable') }}"
    />
@endsection
