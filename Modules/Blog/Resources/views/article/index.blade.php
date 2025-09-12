@extends('layouts.admin.main')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-end mb-3">
                @can('Article Create')
                    <x-button href="{{ route('article.create') }}" class="btn-primary">
                        Tambah Data
                    </x-button>
                @endcan
            </div>
        </div>
    </div>
    <x-data-table
        id="articleTable"
        ajaxUrl="{{ route('article.datatable') }}"
    />
@endsection
