<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    public function index()
    {
        $inventaris = Inventaris::latest()->paginate(10);

        return view('modules.inventaris.index', compact('inventaris'));
    }

    public function create()
    {
        return view('modules.inventaris.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Barang' => 'required|string|max:100',
            'Merek' => 'required|string|max:100',
            'Kondisi' => 'required|string|max:100',
        ]);

        Inventaris::create($validated);

        return redirect()->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil ditambahkan.');
    }

    public function edit(Inventaris $inventari)
{
    return view('modules.inventaris.edit', [
        'inventaris' => $inventari,
    ]);
}

    public function update(Request $request, Inventaris $inventari)
    {
        $validated = $request->validate([
            'Barang' => 'required|string|max:100',
            'Merek' => 'required|string|max:100',
            'Kondisi' => 'required|string|max:100',
        ]);

        $inventari->update($validated);

        return redirect()->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil diperbarui.');
    }

    public function destroy(Inventaris $inventari)
    {
        $inventari->delete();

        return redirect()->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil dihapus.');
    }
}