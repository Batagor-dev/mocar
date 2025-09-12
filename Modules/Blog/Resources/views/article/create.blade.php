@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('article.store') }}" enctype="multipart/form-data">
                    @csrf
                    @include('blog::article._form', ['submitLabel' => 'Simpan','value' => null])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
