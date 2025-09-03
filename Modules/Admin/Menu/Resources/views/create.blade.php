@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('menu.store') }}">
                    @csrf
                    @include('menu::_form', ['submitLabel' => 'Simpan','value' => null])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
