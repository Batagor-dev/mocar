@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('article-tag.update',$tag->slug) }}">
                    @csrf
                    @method('PUT')
                    @include('blog::tag._form', ['submitLabel' => 'Update', 'value' => $tag])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
