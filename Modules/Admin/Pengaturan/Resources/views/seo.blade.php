@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('pengaturan-seo.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <x-form-field
                        name="general[seo_title]"
                        label="SEO Title"
                        placeholder="Masukkan SEO Title"
                        :value="$settings->general->seo_title"
                    />

                    <x-form-field
                        name="general[seo_description]"
                        label="SEO Description"
                        type="textarea"
                        placeholder="Masukkan SEO Description"
                        :value="$settings->general->seo_description"
                    />

                    <x-form-field
                        name="general[seo_keywords]"
                        label="SEO Keywords"
                        placeholder="Masukkan SEO Keywords, pisahkan dengan koma"
                        :value="$settings->general->seo_keywords"
                    />

                    <x-form-field
                        name="general[og_site_name]"
                        label="Open Graph Site Name"
                        placeholder="Masukkan OG Site Name"
                        :value="$settings->general->og_site_name"
                    />

                    <x-form-field
                        name="general[og_type]"
                        label="Open Graph Type"
                        placeholder="Masukkan OG Type"
                        :value="$settings->general->og_type"
                    />

                    <x-form-field
                        name="general[og_image]"
                        label="Open Graph Image"
                        type="file"
                        :value="$settings->general->og_image"
                    />

                    <x-form-field
                        name="general[twitter_card]"
                        label="Twitter Card Type"
                        placeholder="Masukkan Twitter Card Type"
                        :value="$settings->general->twitter_card"
                    />

                    <x-form-field
                        name="general[twitter_site]"
                        label="Twitter Site"
                        placeholder="Masukkan Twitter Site"
                        :value="$settings->general->twitter_site"
                    />

                    <x-form-field
                        name="general[jsonld_type]"
                        label="JSON-LD Type"
                        placeholder="Masukkan JSON-LD Type"
                        :value="$settings->general->jsonld_type"
                    />

                    <x-form-field
                        name="general[jsonld_logo]"
                        label="JSON-LD Logo"
                        type="file"
                        :value="$settings->general->jsonld_logo"
                    />
                    <div class="d-flex justify-content-end gap-2">
                        <x-button type="submit" class="btn-primary">
                            Update
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
