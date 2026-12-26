<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::orderBy('nama_obat')->get();

        return view('admin.obat.index', compact('obats'));
    }

    public function create()
    {
        return view('admin.obat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => ['required', 'string', 'max:255'],
            'kemasan' => ['required', 'string', 'max:35'],
            'stok' => ['sometimes', 'required', 'integer', 'min:0', 'max:4294967295'],
            'harga' => ['required', 'integer', 'min:0', 'max:2147483647'],
        ]);
        $validated['stok'] ??= 0;

        Obat::create($validated);

        return redirect()
            ->route('obat.index')
            ->with('message', 'Obat berhasil ditambahkan.')
            ->with('type', 'success');
    }

    public function edit(string $id)
    {
        $obat = Obat::findOrFail($id);

        return view('admin.obat.edit', compact('obat'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_obat' => ['required', 'string', 'max:255'],
            'kemasan' => ['required', 'string', 'max:35'],
            'stok' => ['sometimes', 'required', 'integer', 'min:0', 'max:4294967295'],
            'harga' => ['required', 'integer', 'min:0', 'max:2147483647'],
        ]);

        $obat = Obat::findOrFail($id);
        $obat->update($validated);

        return redirect()
            ->route('obat.index')
            ->with('message', 'Data obat berhasil diperbarui.')
            ->with('type', 'success');
    }

    public function destroy(string $id)
    {
        $obat = Obat::findOrFail($id);
        $obat->delete();

        return redirect()
            ->route('obat.index')
            ->with('message', 'Obat berhasil dihapus.')
            ->with('type', 'success');
    }
}
