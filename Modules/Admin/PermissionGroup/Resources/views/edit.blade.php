@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('permission-group.update',$permissionGroup->uuid) }}">
                    @csrf
                    @method('PUT')
                    @include('permissiongroup::_form', ['submitLabel' => 'Update', 'value' => $permissionGroup])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
