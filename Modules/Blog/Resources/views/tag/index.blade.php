@extends('layouts.admin.main')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-end mb-3">
                @can('Article Tag Create')
                    <x-button href="{{ route('article-tag.create') }}" class="btn-primary">
                        Tambah Data
                    </x-button>
                @endcan
            </div>
        </div>
    </div>
    <x-data-table
        id="articleTagTable"
        ajaxUrl="{{ route('article-tag.datatable') }}"
    />
@endsection
