@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">{{ $title }}</h1>
    <a class="btn btn-primary" href="{{ route($route.'.create') }}">Tambah</a>
</div>
<div class="table-responsive">
<table class="table table-striped table-bordered bg-white">
    <thead><tr>
        @foreach ($fields as $f)<th>{{ $f[0] }}</th>@endforeach
        @if ($route === 'items')<th>Stok Akhir</th>@endif
        <th>Aksi</th>
    </tr></thead>
    <tbody>
    @forelse ($rows as $row)
        <tr>
            @foreach ($fields as $name => $f)
                <td>{{ isset($f[3]) ? data_get($row, $f[3]) : ($f[1] === 'select' ? $f[2][$row->$name] : $row->$name) }}</td>
            @endforeach
            @if ($route === 'items')<td>{{ $row->stock }}</td>@endif
            <td class="text-nowrap">
                <a class="btn btn-warning btn-sm" href="{{ route($route.'.edit', $row) }}">Edit</a>
                <form class="d-inline" method="POST" action="{{ route($route.'.destroy', $row) }}" onsubmit="return confirm('Hapus data ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="10" class="text-center">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $rows->links('pagination::bootstrap-5') }}
@endsection
