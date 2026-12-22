<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengarang;

class PengarangController extends Controller
{
    public function index()
    {

        $pengarang = Pengarang::all();
        return view('pengarang.index', ['post' => $pengarang]);
    }

    public function store(Request $request)
    {

        $pengarang = Pengarang::firstOrCreate(
            ['nama' => $request->nama],
            [
                'kebangsaan' => $request->kebangsaan,
                'biodata' => $request->biodata,
            ]
        );


        return redirect()->route('pengarang.index')->with('success', 'Data ditambahkan.');
    }

    public function update(Request $request, Pengarang $pengarang)
    {

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kebangsaan' => 'nullable|string|max:100',
            'biodata' => 'nullable|string',
        ]);

        $pengarang->update($validated);


        return redirect()->route('pengarang.index')
            ->with('success', 'Data pengarang berhasil diperbarui.');
    }

    public function destroy(Pengarang $pengarang)
    {

        $pengarang->delete();


        return redirect()->route('pengarang.index')
            ->with('success', 'Data pengarang berhasil dihapus.');
    }

    public function create()
    {
        return view('pengarang.create');
    }

    public function edit(Pengarang $pengarang)
    {
        return view('pengarang.edit', compact('pengarang'));
    }
}
