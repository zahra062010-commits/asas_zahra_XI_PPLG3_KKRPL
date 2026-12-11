@extends('layouts.app')
@section('title', 'Verifikasi Keamanan')
@section('no_nav', '1')

@section('content')
<div class="login-wrap">
    <div class="login-card">
        <form class="login-inner" method="POST" action="{{ route('login.store') }}">
            @csrf
            <h1>Verifikasi<br>keamanan</h1>

            @if ($errors->any())
                <div class="pesan-error">{{ $errors->first() }}</div>
            @endif
            @if (session('status'))
                <div class="pesan-sukses">{{ session('status') }}</div>
            @endif

            <label for="name">Nama</label>
            <input class="input" type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="username" required>

            <label for="password">Password</label>
            <input class="input" type="password" id="password" name="password" autocomplete="current-password" required>

            <button type="submit" class="btn-mint">Masuk</button>
        </form>
    </div>
</div>

<a href="{{ route('home') }}" class="btn-mint login-kembali">
    kembali
    <svg class="arrow" viewBox="0 0 36 20" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 10h33M25 2l9 8-9 8"/></svg>
</a>
@endsection
