<div class="d-flex gap-2 align-items-center">
    @foreach ($link as $key => $val)
        @if ($key == 'GET')
            @foreach ($val as $item)
                @if (isset($item['permission']))
                    @can($item['permission'])
                        <a href="{{ $item['route'] }}" class="btn btn-sm {{ $item['class'] }}">
                            <i data-feather="{{ $item['icon'] }}"></i>
                        </a>
                    @endcan
                @else
                    <a href="{{ $item['route'] }}" class="btn btn-sm {{ $item['class'] }}">
                        <i data-feather="{{ $item['icon'] }}"></i>
                    </a>
                @endif
            @endforeach
        @endif
        @if ($key == 'DELETE')
            @foreach ($val as $item)
                @if (isset($item['permission']))
                    @can($item['permission'])
                        <form action="{{ $item['route'] }}" method="POST" onsubmit="return confirm('Yakin mau hapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm {{ $item['class'] }}"> <i data-feather="{{ $item['icon'] }}"></i></button>
                        </form>
                    @endcan
                @else
                    <form action="{{ $item['route'] }}" method="POST" onsubmit="return confirm('Yakin mau hapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm {{ $item['class'] }}"> <i data-feather="{{ $item['icon'] }}"></i></button>
                    </form>
                @endif
            @endforeach
        @endif
        @if ($key == 'PATCH')
            @foreach ($val as $item)
                @if (isset($item['permission']))
                    @can($item['permission'])
                        <form action="{{ $item['route'] }}" method="POST" class="status-form">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="Active"   {{ $user->status == 'Active'   ? 'selected' : '' }}>Active</option>
                                <option value="Non Active" {{ $user->status == 'Non Active' ? 'selected' : '' }}>Non Active</option>
                                <option value="Banned"   {{ $user->status == 'Banned'   ? 'selected' : '' }}>Banned</option>
                                <option value="Suspended"{{ $user->status == 'Suspended'? 'selected' : '' }}>Suspended</option>
                            </select>
                        </form>
                    @endcan
                @endif
            @endforeach
        @endif
    @endforeach
</div>
