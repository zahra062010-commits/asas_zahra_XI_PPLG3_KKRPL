<?php

namespace App\Http\Controllers;

use App\Http\Requests\Projek\ProjekRequest;
use App\Models\Projek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProjekController extends Controller
{
    public function index()
    {
        $projek = Projek::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('portofolio.projek.index', compact('projek'));
    }

    public function create()
    {
        return view('portofolio.projek.create');
    }

    public function store(ProjekRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('projek-logos', 'public');
        }

        Projek::create($data);

        return redirect()->route('projek')
            ->with('success', 'Projek berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        // Opsional: tambahkan logika detail projek di sini jika dibutuhkan
    }

    public function edit(Projek $projek)
    {
        return view('portofolio.projek.edit', compact('projek'));
    }

    public function update(ProjekRequest $request, Projek $projek)
    {
        $validated = $request->validated();

        if ($request->hasFile('logo')) {
            if ($projek->logo && Storage::disk('public')->exists($projek->logo)) {
                Storage::disk('public')->delete($projek->logo);
            }

            $validated['logo'] = $request->file('logo')->store('projek-logos', 'public');
        }

        $validated['is_featured'] = $request->boolean('is_featured');

        $projek->update($validated);

        return redirect()->back()->with('success', 'Data projek berhasil diperbarui!');
    }

    public function destroy(Projek $projek)
    {
        if ($projek->logo && Storage::disk('public')->exists($projek->logo)) {
            Storage::disk('public')->delete($projek->logo);
        }

        $projek->delete();

        return redirect()->route('projek')->with('success', 'Data projek berhasil dihapus!');
    }
}