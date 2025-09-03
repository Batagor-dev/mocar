@props(['item','x'])   {{-- satu node menu/children --}}

@php
   $isActive = isMenuActive($item);
@endphp

<li class="{{ $isActive ? 'menuitem-active' : '' }}">
    @if(!empty($item['child']))
        <a href="#sidebar-{{ $x }}"
           data-bs-toggle="collapse"
           class="{{ $isActive ? '' : 'collapsed' }}">
            @if (!is_null($item['icon']) && $item['icon'] !== '')
                <i data-feather="{{ $item['icon'] }}"></i>
            @endif
            <span>{{ $item['label'] }}</span>
            <span class="menu-arrow"></span>
        </a>

        <div class="collapse {{ $isActive ? 'show' : '' }}" id="sidebar-{{ $x }}">
            <ul class="nav-second-level">
                @foreach($item['child'] as $child)
                    @include('components.sidebar-item', [
                        'item' => $child,
                        'x'    => $x.'-'.rand(10,99)
                    ])
                @endforeach
            </ul>
        </div>
    @else
        <a href="{{ safe_route($item['route']) }}"
           class="tp-link {{ $isActive ? 'active' : '' }}">
            @if (!is_null($item['icon']) && $item['icon'] !== '')
                <i data-feather="{{ $item['icon'] }}"></i>
            @endif
            <span>{{ $item['label'] }}</span>
        </a>
    @endif
</li>
