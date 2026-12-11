@extends('layouts.app')
@section('title', 'Selamat Datang')
@section('no_nav', '1')

@section('content')
<section class="welcome">
    <div class="welcome-left">
        <img class="welcome-bg" src="{{ asset('images/bg-welcome.png') }}" alt="">
        <div class="welcome-blob"></div>

        <div class="welcome-brand">
            <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK Negeri 4 Tasikmalaya">
            <span>SMK NEGERI 4<br>TASIKMALAYA</span>
        </div>

        <div class="welcome-body">
            <h2>Selamat Datang Di Jurusan</h2>
            <h1>PPLG</h1>
            <p>Pengembangan perangkat lunak dan gim</p>
            <a href="{{ route('dashboard') }}" class="btn-teal">Apa itu PPLG ?</a>
        </div>
    </div>

    <div class="welcome-right">
        <img src="{{ asset('images/pplg-shape.png') }}" alt="Logo PPLG">
    </div>
</section>
@endsection
