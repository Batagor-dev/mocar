@extends('layouts.admin.main')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-end mb-3">
                @can('User Create')
                    <x-button href="{{ route('user.create') }}" class="btn-primary">
                        Tambah Data
                    </x-button>
                @endcan
            </div>
        </div>
    </div>
    <x-data-table
        id="userTable"
        ajaxUrl="{{ route('user.datatable') }}"
    />
@endsection
