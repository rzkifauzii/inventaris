@extends('layouts.app')
@section('content')
<h1 class="h3 mb-3">Dashboard</h1>
<div class="row g-3 mb-4">
    @foreach ($totals as $label => $total)
        <div class="col-6 col-md-3"><div class="card"><div class="card-body">
            <div class="text-muted">{{ $label }}</div><div class="h2 mb-0">{{ $total }}</div>
        </div></div></div>
    @endforeach
</div>
<h2 class="h5">Stok Menipis (5 atau kurang)</h2>
<ul class="list-group">
    @forelse ($lowStock as $item)
        <li class="list-group-item">{{ $item->name }} ({{ $item->category->name }}): <b>{{ $item->stock }}</b></li>
    @empty
        <li class="list-group-item">Tidak ada.</li>
    @endforelse
</ul>
@endsection
