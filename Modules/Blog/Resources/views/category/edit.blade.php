@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('article-category.update',$category->slug) }}">
                    @csrf
                    @method('PUT')
                    @include('blog::category._form', ['submitLabel' => 'Update', 'value' => $category])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
