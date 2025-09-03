@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('user.update',$user->uuid) }}">
                    @csrf
                    @method('PUT')
                    @include('user::._form', ['submitLabel' => 'Update', 'value' => $user])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
