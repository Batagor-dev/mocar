@props(['sidebar'])   {{-- array hasil getAllMenuWithGroup() --}}

@foreach($sidebar as $group)
    {{-- Judul group --}}
    <li class="menu-title">{{ $group['group'] }}</li>

    {{-- ganti @each dengan @foreach + @include --}}
    @foreach($group['details'] as $item)
        @include('components.sidebar-item', [
            'item' => $item,
            'x'    => \Illuminate\Support\Str::random(8) // atau rand(1000,9999)
        ])
    @endforeach
@endforeach
