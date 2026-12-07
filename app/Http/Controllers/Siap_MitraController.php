<?php

namespace App\Http\Controllers;

use App\Models\Siap_Mitra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Siap_MitraController extends Controller
{
    public function index(Request $request)
    {
        $query = Siap_Mitra::query();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $mitras = $query->latest()->paginate(10)->withQueryString();
        return view('siap_mitra.index', compact('mitras'));
    }

    public function create()
    {
        return view('siap_mitra.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_mitra' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kontak' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|boolean',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('mitra', 'public');
        }

        Siap_Mitra::create($validated);

        return redirect()->route('mitra.index')->with('success', 'Mitra berhasil ditambahkan.');
    }

    public function show(Siap_Mitra $mitra)
    {
        return view('siap_mitra.show', compact('mitra'));
    }

    public function edit(Siap_Mitra $mitra)
    {
        return view('siap_mitra.edit', compact('mitra'));
    }

    public function update(Request $request, Siap_Mitra $mitra)
    {
        $validated = $request->validate([
            'nama_mitra' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kontak' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|boolean',
        ]);

        if ($request->hasFile('logo')) {
            if ($mitra->logo) {
                Storage::disk('public')->delete($mitra->logo);
            }
            $validated['logo'] = $request->file('logo')->store('mitra', 'public');
        }

        $mitra->update($validated);

        return redirect()->route('mitra.index')->with('success', 'Mitra berhasil diperbarui.');
    }

    public function destroy(Siap_Mitra $mitra)
    {
        if ($mitra->logo) {
            Storage::disk('public')->delete($mitra->logo);
        }
        $mitra->delete();
        
        return redirect()->route('mitra.index')->with('success', 'Mitra berhasil dihapus.');
    }
}
