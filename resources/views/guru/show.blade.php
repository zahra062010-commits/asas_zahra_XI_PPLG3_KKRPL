@extends('layouts.app')
@section('title', $guru['nama'])
@section('no_nav', '1')

@section('content')
<section class="detail">
    <span class="avatar lg"><img src="{{ asset('images/'.$guru['foto']) }}" alt="{{ $guru['nama'] }}"></span>

    <h1>{{ $guru['nama'] }}</h1>

    <div class="detail-isi">
        {{-- Isi biodata / mata pelajaran guru di sini --}}
        {{ $guru['bio'] ?? '' }}
    </div>

    <a href="{{ route('guru.index') }}" class="btn-mint">
        kembali
        <svg class="arrow" viewBox="0 0 36 20" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 10h33M25 2l9 8-9 8"/></svg>
    </a>
</section>
@endsection
