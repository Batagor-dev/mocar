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
                        name="seo_title"
                        label="SEO Title"
                        placeholder="Masukkan SEO Title"
                        :value="$settings->seo_title"
                    />

                    <x-form-field
                        name="seo_description"
                        label="SEO Description"
                        type="textarea"
                        placeholder="Masukkan SEO Description"
                        :value="$settings->seo_description"
                    />

                    <x-form-field
                        name="seo_keywords"
                        label="SEO Keywords"
                        placeholder="Masukkan SEO Keywords, pisahkan dengan koma"
                        :value="$settings->seo_keywords"
                    />

                    <x-form-field
                        name="og_site_name"
                        label="Open Graph Site Name"
                        placeholder="Masukkan OG Site Name"
                        :value="$settings->og_site_name"
                    />

                    <x-form-field
                        name="og_type"
                        label="Open Graph Type"
                        placeholder="Masukkan OG Type"
                        :value="$settings->og_type"
                    />

                    <x-form-field
                        name="og_image"
                        label="Open Graph Image"
                        type="file"
                        :value="$settings->og_image"
                    />

                    <x-form-field
                        name="twitter_card"
                        label="Twitter Card Type"
                        placeholder="Masukkan Twitter Card Type"
                        :value="$settings->twitter_card"
                    />

                    <x-form-field
                        name="twitter_site"
                        label="Twitter Site"
                        placeholder="Masukkan Twitter Site"
                        :value="$settings->twitter_site"
                    />

                    <x-form-field
                        name="jsonld_type"
                        label="JSON-LD Type"
                        placeholder="Masukkan JSON-LD Type"
                        :value="$settings->jsonld_type"
                    />

                    <x-form-field
                        name="jsonld_logo"
                        label="JSON-LD Logo"
                        type="file"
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
