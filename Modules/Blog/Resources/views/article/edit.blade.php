@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('article.update',$article->slug) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('blog::article._form', ['submitLabel' => 'Update', 'value' => $article])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
