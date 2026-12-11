@extends('layouts.app')
@section('title', 'Data Guru')

@section('content')
<div class="page">
    <div class="guru-head">
        <div class="guru-title">
            <img src="{{ asset('images/icon-guru.png') }}" alt="">
            <h1>DATA<br>GURU<br>PPLG</h1>
        </div>

        {{-- Guru yang tampil di lingkaran kanan atas (Pa Taufik) --}}
        <a href="{{ route('guru.show', $kepala['slug']) }}" class="kepala">
            <span class="avatar xs"><img src="{{ asset('images/'.$kepala['foto']) }}" alt="{{ $kepala['nama'] }}"></span>
            {{ $kepala['panggilan'] }}
        </a>
    </div>

    <div class="guru-grid">
        @foreach ($gurus as $guru)
            <a href="{{ route('guru.show', $guru['slug']) }}" class="guru-card">
                <span class="avatar sm"><img src="{{ asset('images/'.$guru['foto']) }}" alt="{{ $guru['nama'] }}"></span>
                {{ $guru['panggilan'] }}
            </a>
        @endforeach
    </div>
</div>
@endsection
