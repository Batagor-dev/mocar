@php
    use Diglactic\Breadcrumbs\Breadcrumbs;

    $breadcrumbs = Breadcrumbs::generate();
    $lastBreadcrumb = $breadcrumbs->last();
@endphp

@extends('layouts.admin.main')

@push('plugin_styles')
    <link href="{{ assetx('template', 'libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ assetx('template', 'libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-end mb-3">
            @can('Car Create')
                <x-button href="{{ route('car.create') }}" class="btn-primary">
                    Tambah Data
                </x-button>
            @endcan
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $lastBreadcrumb?->title ?? 'Halaman' }}</h5>
            </div>
            <div class="card-body">
                <table id="responsive-datatable" class="table table-bordered dt-responsive table-responsive nowrap">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Merek</th>
                            <th>Type</th>
                            <th>Tahun</th>
                            <th>Harga</th>
                            <th>Keywords</th>
                            <th>Excerpt</th>
                            <th>Author</th>
                            <th>Photo</th>
                            @canany(['Car Update', 'Car Delete'])
                                <th>Action</th>
                            @endcanany
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cars as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->name }}</td> 
                                <td>{{ $item->phone }}</td> 
                                <td>{{ $item->merek->name ?? '-' }}</td>
                                <td>{{ $item->type->name ?? '-' }}</td>
                                <td>{{ $item->tahun }}</td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>{{ is_array($item->keywords) ? implode(', ', $item->keywords) : $item->keywords }}</td>
                                <td>{{ $item->excerpt }}</td>
                                <td>{{ $item->author->username ?? '-' }}</td>
                                <td>
                                    @if($item->images)
                                        @php
                                            $images = is_array($item->images) 
                                                ? $item->images 
                                                : json_decode($item->images, true);

                                            $mediumImage = $images[0]['medium'] ?? null;
                                        @endphp

                                        @if($mediumImage)
                                            <img src="{{ asset('storage/' . $mediumImage) }}" alt="Photo" width="100">
                                        @else
                                            -
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>

                                @canany(['Car Update', 'Car Delete'])
                                    <td>
                                        @can('Car Update')
                                            <a href="{{ route('car.edit', $item->uuid) }}" 
                                            class="btn btn-sm btn-primary text-white">
                                                <i data-feather="edit-3" stroke="white"></i>
                                            </a>
                                        @endcan

                                        @can('Car Delete')
                                            <form method="POST" 
                                                action="{{ route('car.destroy', $item->uuid) }}" 
                                                id="form-delete-{{ $loop->iteration }}" 
                                                class="d-inline">
                                                @csrf    
                                                @method('DELETE')
                                                <a href="javascript:void(0)" 
                                                onclick="Swal.fire({
                                                    title: 'Are you sure?',
                                                    text: 'Once deleted, you will not be able to recover this data!',
                                                    icon: 'warning',
                                                    showCancelButton: true,
                                                    confirmButtonColor: '#3085d6',
                                                    cancelButtonColor: '#d33',
                                                    confirmButtonText: 'Yes, delete it!',
                                                    cancelButtonText: 'Cancel'
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        document.getElementById('form-delete-{{ $loop->iteration }}').submit();
                                                    }
                                                });" 
                                                class="btn btn-sm btn-danger text-white">
                                                    <i data-feather="trash" stroke="white"></i>
                                                </a>
                                            </form>
                                        @endcan
                                    </td>
                                @endcanany
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('plugin_scripts')
    <script src="{{ assetx('template','libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ assetx('template','libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ assetx('template','libs/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ assetx('template','libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js') }}"></script>
    <script src="{{ assetx('template','js/pages/datatable.init.js') }}"></script>
@endpush
