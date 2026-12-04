@extends('layouts.app')
@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 400px">
    <div class="card-body">
        <h1 class="h4 mb-3">Login Inventaris</h1>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label class="form-label" for="email">Email</label>
            <input class="form-control mb-3" type="email" id="email" name="email" value="{{ old('email') }}" required>
            <label class="form-label" for="password">Password</label>
            <input class="form-control mb-3" type="password" id="password" name="password" required>
            <label class="mb-3"><input type="checkbox" name="remember"> Ingat saya</label>
            <button class="btn btn-primary w-100">Masuk</button>
        </form>
    </div>
</div>
@endsection
