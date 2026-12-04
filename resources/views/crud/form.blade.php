@extends('layouts.app')
@section('content')
<h1 class="h3 mb-3">{{ $row->exists ? 'Edit' : 'Tambah' }} {{ $title }}</h1>
<form class="card card-body" method="POST" action="{{ $row->exists ? route($route.'.update', $row) : route($route.'.store') }}">
    @csrf
    @if ($row->exists) @method('PUT') @endif
    @foreach ($fields as $name => $f)
        <div class="mb-3">
            <label class="form-label" for="{{ $name }}">{{ $f[0] }}</label>
            @if ($f[1] === 'select')
                <select class="form-select" id="{{ $name }}" name="{{ $name }}">
                    <option value="">-- Pilih --</option>
                    @foreach ($f[2] as $value => $label)
                        <option value="{{ $value }}" @selected(old($name, $row->$name) == $value)>{{ $label }}</option>
                    @endforeach
                </select>
            @else
                <input class="form-control" type="{{ $f[1] }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $row->$name) }}">
            @endif
        </div>
    @endforeach
    <div>
        <button class="btn btn-primary">Simpan</button>
        <a class="btn btn-secondary" href="{{ route($route.'.index') }}">Batal</a>
    </div>
</form>
@endsection
