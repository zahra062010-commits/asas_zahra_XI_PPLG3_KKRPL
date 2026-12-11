@extends('layouts.app')
@section('title', 'About')

@section('content')
<section class="about">
    <div class="about-kiri">
        <div class="head">
            <img src="{{ asset('images/avatar-user.png') }}" alt="Foto profil">
            <h1>Tentang<br>saya</h1>
        </div>

        <p>
            saya adalah seorang siswa di SMK N 4 TASIKMALAYA yang mengambil jurusan PPLG.
            Di masa depan saya ingin kuliah di UGM mengambil jurusan HUKUM
        </p>

        <div class="keahlian">
            <div>
                <h3>keahlian saya</h3>
                <ul>
                    <li>CSS</li>
                    <li>HTML</li>
                </ul>
            </div>
            <img src="{{ asset('images/ilustrasi-komputer.png') }}" alt="">
        </div>
    </div>

    <div class="about-kanan">
        <div class="foto-frame">
            <img src="{{ asset('images/foto-about.png') }}" alt="Foto saya">
        </div>
    </div>
</section>

<a href="{{ route('dashboard') }}" class="btn-mint about-kembali">
    kembali
    <svg class="arrow" viewBox="0 0 36 20" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 10h33M25 2l9 8-9 8"/></svg>
</a>
@endsection
