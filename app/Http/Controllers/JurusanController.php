<?php

namespace App\Http\Controllers;

class JurusanController extends Controller
{
    /** Data guru sementara (nanti bisa diganti dengan model/database). */
    private function gurus(): array
    {
        return [
            ['slug' => 'imas',     'panggilan' => 'Bu imas masruroh', 'nama' => 'Bu Imas masruroh S.T',            'foto' => 'guru-wanita.png'],
            ['slug' => 'bintang',  'panggilan' => 'Pa bintang',       'nama' => 'Pa bintang anugrahi widhi S.T',   'foto' => 'guru-pria.png'],
            ['slug' => 'andi',     'panggilan' => 'Pa andi',          'nama' => 'Pa andi muhammad permadi S.KOM',  'foto' => 'guru-pria.png'],
            ['slug' => 'suminar',  'panggilan' => 'Bu suminar',       'nama' => 'Bu suminar S.KOM M.KOM',          'foto' => 'guru-wanita.png'],
            ['slug' => 'lisye',    'panggilan' => 'Bu lisye',         'nama' => 'Bu lisye diana inggriani S.KOM',  'foto' => 'guru-wanita.png'],
            ['slug' => 'adi',      'panggilan' => 'Pa adi',           'nama' => 'Pa adi iasan S.T',                'foto' => 'guru-pria.png'],
            ['slug' => 'deni',     'panggilan' => 'Pa deni',          'nama' => 'Pa deni maulana S.T',             'foto' => 'guru-pria.png'],
            ['slug' => 'zul',      'panggilan' => 'pa zull',          'nama' => 'Pa zul hilmi S.T',                'foto' => 'guru-pria.png'],
        ];
    }

    private function kepala(): array
    {
        return ['slug' => 'taufik', 'panggilan' => 'Pa toufik', 'nama' => 'Pa taufik hidayat S.KOM', 'foto' => 'guru-pria.png'];
    }

    public function home()      { return view('home'); }
    public function dashboard() { return view('dashboard'); }
    public function about()     { return view('about'); }

    public function guruIndex()
    {
        return view('guru.index', [
            'gurus'  => $this->gurus(),
            'kepala' => $this->kepala(),
        ]);
    }

    public function guruShow(string $slug)
    {
        $guru = collect($this->gurus())->push($this->kepala())->firstWhere('slug', $slug);
        abort_if(! $guru, 404);

        return view('guru.show', compact('guru'));
    }
}
