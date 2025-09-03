@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('permission.update',$permission->uuid) }}">
                    @csrf
                    @method('PUT')
                    @include('permission::_form', ['submitLabel' => 'Update', 'value' => $permission])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
