@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page">
    <section class="panel dash">
        <div class="dash-teks">
            <p>
                Jurusan PPLG adalah singkatan dari pengembangan perangkat lunak dan Gim,
                dan PPLG sendiri adalah evolusi dari jurusan RPL (Rekayasa perangkat lunak).
                Program keahlian ini berfokus pada pembuatan, pengembangan dan pemeliharaan
                software (aplikasi, web) serta game meliputi coding, desain dan algoritma
                untuk menciptakan produk digital yang berkualitas
            </p>
        </div>

        <div class="dash-foto">
            <img src="{{ asset('images/foto-dashboard.png') }}" alt="Siswa jurusan PPLG SMKN 4 Tasikmalaya">
        </div>

        <div class="fasilitas">
            <h3>Fasilitas</h3>
            <ul>
                <li>Lab komputer</li>
                <li>AC</li>
                <li>WIFI</li>
                <li>Laptop</li>
            </ul>
        </div>
    </section>
</div>
@endsection
