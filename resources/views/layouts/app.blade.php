<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
@auth
<nav class="navbar navbar-dark bg-primary">
    <div class="container justify-content-start flex-wrap gap-3">
        <a class="navbar-brand" href="{{ route('dashboard') }}">Inventaris</a>
        @foreach (['categories' => 'Kategori', 'suppliers' => 'Supplier', 'items' => 'Barang', 'transactions' => 'Transaksi'] as $r => $label)
            <a class="link-light text-decoration-none" href="{{ route($r.'.index') }}">{{ $label }}</a>
        @endforeach
        <form method="POST" action="{{ route('logout') }}" class="ms-auto">
            @csrf
            <button class="btn btn-outline-light btn-sm">Logout</button>
        </form>
    </div>
</nav>
@endauth
<main class="container py-4">
    @foreach (['success' => 'success', 'error' => 'danger'] as $key => $color)
        @if (session($key))<div class="alert alert-{{ $color }}">{{ session($key) }}</div>@endif
    @endforeach
    @if ($errors->any())
        <div class="alert alert-danger">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif
    @yield('content')
</main>
</body>
</html>
