@php
    use Diglactic\Breadcrumbs\Breadcrumbs;

    $breadcrumbs = Breadcrumbs::generate();
    $lastBreadcrumb = $breadcrumbs->last();
@endphp

@if (Breadcrumbs::exists())
    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">{{ $lastBreadcrumb?->title ?? 'Halaman' }}</h4>
        </div>

        <div class="text-end">
            @include('components.breadcrumbs-template')
        </div>
    </div>
@endif
