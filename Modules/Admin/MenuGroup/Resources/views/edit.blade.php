@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('menu-group.update',$menuGroup->uuid) }}">
                    @csrf
                    @method('PUT')
                    @include('menugroup::_form', ['submitLabel' => 'Update', 'value' => $menuGroup])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
