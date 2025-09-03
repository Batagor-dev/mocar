@extends('layouts.admin.main')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div id="roles-tree"></div>
                    <form id="role-form" action="{{ route('role.permission.store', $role->uuid) }}" method="POST" data-ajax="{{ route('role.permission.data',$role->uuid) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="permissions" id="permissions-input">
                        <div class="d-flex justify-content-end gap-2">
                            <x-button href="{{ route('role.index') }}" class="btn-danger">
                                Kembali
                            </x-button>
                            <x-button type="submit" class="btn-primary">
                                Simpan
                            </x-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('plugin_scripts')
    <script src="{{ assetx('cdn','https://cdnjs.cloudflare.com/ajax/libs/jstree/3.3.12/jstree.min.js') }}"></script>
@endpush

@push('plugin_styles')
    <link rel="stylesheet" href="{{ assetx('cdn','https://cdnjs.cloudflare.com/ajax/libs/jstree/3.3.12/themes/default/style.min.css') }}" />
@endpush

@push('scripts')
    <script src="{{ assetx('page','role/role-permission.js') }}"></script>
@endpush
