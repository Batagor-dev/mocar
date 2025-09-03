@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('role.update',$role->uuid) }}">
                    @csrf
                    @method('PUT')
                    @include('role::_form', ['submitLabel' => 'Update', 'value' => $role])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
