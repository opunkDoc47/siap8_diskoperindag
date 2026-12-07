<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Web_Kategori_Produk_model;
use App\Models\Web_Produk_model;

class Web_MarketDataController extends Controller
{
    /**
     * Get market data per pasar (per market).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function pricePerMarket()
    {
        $kategori_produk = Web_Kategori_Web_Produk_model::orderBy('urutan', 'ASC')->get();
        
        $tampPasar = array();
        foreach ($kategori_produk as $val) {
            $tampPasar[$val->slug_kategori_produk][] = Web_Produk_model::with('detail_sub')
                ->with('produk_kategori')
                ->where('id_kategori_produk', $val->id_kategori_produk)
                ->orderBy('produk.id_produk', 'ASC')
                ->get();
        }

        return response()->json([
            'success' => true,
            'data' => $tampPasar
        ]);
    }

    public function averagePricePerItem()
    {
        $produks = DB::table('produk_rata_rata')
            ->select(
                'id_pro_rata', 
                'nama_produk', 
                'lokal', 
                'luar',
                DB::raw("AVG(harga_minggu_lalu) as avg_minggu_lalu"),
                DB::raw("AVG(harga_minggu_ini) as avg_minggu_ini")
            )
            ->groupBy('nama_produk')
            ->orderBy(DB::raw("SUM(id_pro_rata)"), 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $produks
        ]);
    }
}