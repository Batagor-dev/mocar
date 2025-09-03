@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('user.role.create',$user->uuid) }}">
                    @csrf
                    <x-form-field
                        name="roles[]"
                        label="Pilih Role"
                        type="select"
                        data-toggle="select2"
                        data-toggle-multiple="multiple"
                        data-toggle-url="{{ route('user.role.data') }}"
                        data-toggle-placeholder="Pilih Role"
                        data-toggle-old="{{ json_encode(old('roles', $userRoles)) }}"
                    />
                    <div class="d-flex justify-content-end gap-2">
                        <x-button href="{{ route('user.index') }}" class="btn-danger">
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
