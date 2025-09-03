<div class="d-flex gap-2">
    @foreach ($link as $key => $val)
        @if ($key == 'GET')
            @foreach ($val as $item)
                <a href="{{ $item['route'] }}" class="btn btn-sm {{ $item['class'] }}">
                     <i data-feather="{{ $item['icon'] }}"></i>
                </a>
            @endforeach
        @endif
        @if ($key == 'DELETE')
            @foreach ($val as $item)
                <form action="{{ $item['route'] }}" method="POST" onsubmit="return confirm('Yakin mau hapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm {{ $item['class'] }}"> <i data-feather="{{ $item['icon'] }}"></i></button>
                </form>
            @endforeach
        @endif
        @if ($key == 'PATCH')
            @foreach ($val as $item)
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
            @endforeach
        @endif
    @endforeach
</div>
