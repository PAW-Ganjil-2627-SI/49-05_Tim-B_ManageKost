<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventarisController extends Controller
{
    public function index(): View
    {
        $inventaris = Inventaris::orderByDesc('id')->get();

        return view('modules.inventaris.index', compact('inventaris'));
    }

    public function create(): View
    {
        return view('modules.inventaris.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Inventaris::create($this->validatedData($request));

        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil ditambahkan.');
    }

    public function edit(Inventaris $inventari): View
    {
        return view('modules.inventaris.edit', ['inventaris' => $inventari]);
    }

    public function update(Request $request, Inventaris $inventari): RedirectResponse
    {
        $inventari->update($this->validatedData($request));

        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil diperbarui.');
    }

    public function destroy(Inventaris $inventari): RedirectResponse
    {
        $inventari->delete();

        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'Barang' => 'required|string|max:100',
            'Merek' => 'required|string|max:100',
            'Kondisi' => 'required|string|max:100',
        ]);
    }
}
