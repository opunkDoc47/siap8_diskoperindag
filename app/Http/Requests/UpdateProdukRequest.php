<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'umkm_id' => 'required|exists:umkms,id',
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:800',
            'kategori' => 'required|in:Kuliner,Kerajinan,Tenun,Perikanan,Pertanian,Mutiara,Pariwisata,Lainnya',
            'no_halal' => 'nullable|string|max:255',
            'no_pirt' => 'nullable|string|max:255',
            'no_bpom' => 'nullable|string|max:255',
            'no_hki' => 'nullable|string|max:255',
            'is_unggulan' => 'nullable|boolean',
        ];
    }
}
