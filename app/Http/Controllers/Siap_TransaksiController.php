<?php

namespace App\Http\Controllers;

use App\Models\Siap_Transaksi;
use App\Models\Siap_Umkm;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTransaksiRequest;
use App\Http\Requests\UpdateTransaksiRequest;

class Siap_TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Siap_Transaksi::with('umkm')->paginate(10);
        return view('siap_transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $umkms = Siap_Umkm::all();
        return view('siap_transaksi.create', compact('umkms'));
    }

    public function store(StoreTransaksiRequest $request)
    {
        Siap_Transaksi::create($request->validated());

        return redirect()->route('transaksi.index')->with('success', 'Data Transaksi berhasil ditambahkan.');
    }

    public function show(Siap_Transaksi $transaksi)
    {
        return view('siap_transaksi.show', compact('transaksi'));
    }

    public function edit(Siap_Transaksi $transaksi)
    {
        $umkms = Siap_Umkm::all();
        return view('siap_transaksi.edit', compact('transaksi', 'umkms'));
    }

    public function update(UpdateTransaksiRequest $request, Siap_Transaksi $transaksi)
    {
        $transaksi->update($request->validated());

        return redirect()->route('transaksi.index')->with('success', 'Data Transaksi berhasil diubah.');
    }

    public function destroy(Siap_Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Data Transaksi berhasil dihapus.');
    }
}

