@props(['id', 'ajaxUrl', 'title'])

@push('plugin_styles')
@once
<link href="{{ assetx('template', 'libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ assetx('template', 'libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
@endonce
@endpush

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $title }}</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table
                        class="table table-bordered table-bordered nowrap dt-responsive"
                        id="{{ $id }}"
                        data-link="{{ $ajaxUrl }}"
                        >
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

@once
@push('plugin_scripts')
<!-- Datatables js -->
<script src="{{ assetx('template','libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<!-- dataTables.bootstrap5 -->
<script src="{{ assetx('template','libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<!-- dataTables.responsive -->
<script src="{{ assetx('template','libs/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<!-- dataTables.responsive.bootstrap5 -->
<script src="{{ assetx('template','libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js') }}"></script>
@endpush
@endonce

@once
@push('scripts')
<script src="{{ assetx('component','js/data-table.js') }}"></script>
@endpush
@endonce
