<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKatalogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'umkm_id' => 'required|exists:umkms,id',
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Kuliner,Kerajinan,Tenun,Perikanan,Pertanian,Mutiara,Pariwisata,Lainnya',
            'jumlah_produk' => 'nullable|integer|min:0',
            'status' => 'required|in:publik,draft',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }
}
