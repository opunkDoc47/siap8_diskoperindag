<?php

namespace App\Http\Controllers;

use App\Models\Siap_Produk;
use App\Models\Siap_Umkm;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProdukRequest;
use App\Http\Requests\UpdateProdukRequest;
use App\Mail\Siap_ProdukTerverifikasiMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class Siap_ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Siap_Produk::with('umkm')->where('is_unggulan', true);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_produk', 'like', "%{$search}%")
                  ->orWhereHas('umkm', function($q) use ($search) {
                      $q->where('nama_usaha', 'like', "%{$search}%");
                  });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $produks = $query->paginate(10)->withQueryString();
        
        $popularCategory = Siap_Produk::select('kategori', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->first();
        $kategoriPopuler = $popularCategory ? $popularCategory->kategori : 'Belum Ada';

        $totalSemuaProduk = Siap_Produk::count();
        $totalTerverifikasi = Siap_Produk::where('status_verifikasi', 'terverifikasi')->count();
        $totalMenunggu = Siap_Produk::where('status_verifikasi', '!=', 'terverifikasi')->count();

        return view('siap_produk.index', compact('produks', 'kategoriPopuler', 'totalSemuaProduk', 'totalTerverifikasi', 'totalMenunggu'));
    }

    public function export(Request $request)
    {
        $query = Siap_Produk::with('umkm');

        // Filter status verifikasi: Default adalah 'menunggu' (belum diverifikasi)
        $status = $request->get('status', 'menunggu');

        if ($status === 'terverifikasi') {
            $query->where('status_verifikasi', 'terverifikasi');
        } elseif ($status === 'all' || $status === 'semua') {
            // Tampilkan semua status
        } else {
            // Default hanya produk yang belum diverifikasi
            $query->where(function ($q) {
                $q->where('status_verifikasi', '!=', 'terverifikasi')
                  ->orWhereNull('status_verifikasi');
            });
            $status = 'menunggu';
        }

        // Filter UMKM spesifik jika ada
        if ($request->filled('umkm_id')) {
            $query->where('umkm_id', $request->umkm_id);
        }

        if ($request->filled('kategori') && $request->kategori !== 'Semua') {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhereHas('umkm', fn ($qU) => $qU->where('nama_usaha', 'like', "%{$search}%"));
            });
        }

        $produks = $query->latest()->get();

        // Group products by UMKM
        $groupedByUmkm = $produks->groupBy('umkm_id');

        $format = $request->get('format', 'excel');

        if ($format === 'print' || $format === 'pdf') {
            return view('siap_produk.export_print', [
                'produks' => $produks,
                'groupedByUmkm' => $groupedByUmkm,
                'status' => $status,
                'kategori' => $request->get('kategori', 'Semua'),
            ]);
        }

        // Export as CSV / Excel
        $filename = 'data-pengajuan-produk-' . ($status === 'menunggu' ? 'belum-verifikasi-' : '') . 'klu-' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($groupedByUmkm) {
            $file = fopen('php://output', 'w');
            // Output UTF-8 BOM so Microsoft Excel reads Indonesian accents and characters properly
            fputs($file, "\xEF\xBB\xBF");

            // Header columns
            fputcsv($file, [
                'No',
                'Nama UMKM / Usaha',
                'Nama Pemilik',
                'Nomor HP / WhatsApp',
                'Kecamatan',
                'Nama Produk',
                'Kategori',
                'Harga (Rp)',
                'Legalitas / Sertifikasi',
                'Status Verifikasi',
                'Tanggal Pengajuan'
            ], ';');

            $no = 1;
            foreach ($groupedByUmkm as $umkmId => $items) {
                $first = $items->first();
                $umkm = $first->umkm;
                $namaUsaha = $umkm ? $umkm->nama_usaha : 'UMKM ID #' . $umkmId;
                $pemilik = $umkm ? $umkm->nama_pemilik : '-';
                $noHp = $umkm ? $umkm->no_hp : '-';
                $kecamatan = $umkm ? $umkm->kecamatan : '-';

                foreach ($items as $produk) {
                    $legalitas = array_filter([
                        $produk->no_halal ? 'Halal: ' . $produk->no_halal : null,
                        $produk->no_pirt ? 'PIRT: ' . $produk->no_pirt : null,
                        $produk->no_bpom ? 'BPOM: ' . $produk->no_bpom : null,
                        $produk->no_hki ? 'HKI: ' . $produk->no_hki : null,
                    ]);

                    fputcsv($file, [
                        $no++,
                        $namaUsaha,
                        $pemilik,
                        $noHp,
                        $kecamatan,
                        $produk->nama_produk,
                        $produk->kategori,
                        $produk->harga,
                        count($legalitas) ? implode(', ', $legalitas) : 'Belum Ada',
                        $produk->status_verifikasi === 'terverifikasi' ? 'Terverifikasi' : 'Menunggu Verifikasi',
                        $produk->created_at ? $produk->created_at->format('d/m/Y H:i') : '-'
                    ], ';');
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function toggleUnggulan(Request $request, Siap_Produk $produk)
    {
        $produk->update(['is_unggulan' => !$produk->is_unggulan]);
        return back()->with('success', 'Status unggulan berhasil diubah.');
    }

    public function toggleVerifikasi(Request $request, Siap_Produk $produk)
    {
        $produk->status_verifikasi = $produk->status_verifikasi === 'terverifikasi'
            ? 'belum diverifikasi'
            : 'terverifikasi';
        $produk->save();

        $status = $produk->status_verifikasi === 'terverifikasi' ? 'Terverifikasi' : 'Belum Diverifikasi';

        // Kirim email notifikasi ke pelaku UMKM saat produk diverifikasi
        if ($produk->status_verifikasi === 'terverifikasi') {
            $umkm = $produk->umkm;
            $email = $umkm?->akun?->email;
            if (!$email && filter_var($umkm?->akun?->username, FILTER_VALIDATE_EMAIL)) {
                $email = $umkm->akun->username;
            }

            if ($email) {
                try {
                    Mail::to($email)->send(new Siap_ProdukTerverifikasiMail($produk));
                } catch (\Throwable $e) {
                    Log::warning('Gagal mengirim email verifikasi produk: ' . $e->getMessage());
                }
            }
        }

        return back()->with('success', 'Status verifikasi produk "' . $produk->nama_produk . '" menjadi ' . $status . '.');
    }

    public function kategori(string $kategori)
    {
        $produks = Siap_Produk::with('umkm')
            ->where('kategori', $kategori)
            ->paginate(12)
            ->withQueryString();

        $total = $produks->total();

        return view('siap_produk.kategori', compact('produks', 'kategori', 'total'));
    }

    public function indexByUmkm(Request $request, Siap_Umkm $umkm)
    {
        $query = Siap_Produk::where('umkm_id', $umkm->id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_produk', 'like', "%{$search}%");
        }

        if ($request->filled('kategori') && $request->kategori !== 'Semua') {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            if ($request->status === 'terverifikasi') {
                $query->where('status_verifikasi', 'terverifikasi');
            } elseif ($request->status === 'menunggu' || $request->status === 'belum_diverifikasi') {
                $query->where('status_verifikasi', '!=', 'terverifikasi');
            } elseif ($request->status === 'unggulan') {
                $query->where('is_unggulan', true);
            }
        }

        $produks = $query->latest()->paginate(10)->withQueryString();
        $totalSemua = $umkm->produks()->count();
        $totalTerverifikasi = $umkm->produks()->where('status_verifikasi', 'terverifikasi')->count();
        $totalMenunggu = $umkm->produks()->where('status_verifikasi', '!=', 'terverifikasi')->count();
        $totalUnggulan = $umkm->produks()->where('is_unggulan', true)->count();
        $totalViews = (int) $umkm->produks()->sum('views');

        return view('siap_produk.index_by_umkm', compact('produks', 'umkm', 'totalSemua', 'totalTerverifikasi', 'totalMenunggu', 'totalUnggulan', 'totalViews'));
    }

    public function create(Request $request)
    {
        $umkms = Siap_Umkm::all();
        $umkm_id = $request->query('umkm_id');
        return view('siap_produk.create', compact('umkms', 'umkm_id'));
    }

    public function store(StoreProdukRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $produkBaru = Siap_Produk::create($data);

        if ($request->has('redirect_umkm_id')) {
            return redirect()->route('admin.umkm.produk.index', $request->redirect_umkm_id)->with('success', 'Data Produk berhasil ditambahkan.');
        }

        return redirect()->route('produk.index')->with('success', 'Data Produk berhasil ditambahkan.');
    }

    public function show(Siap_Produk $produk)
    {
        return view('siap_produk.show', compact('produk'));
    }

    public function edit(Request $request, Siap_Produk $produk)
    {
        $umkms = Siap_Umkm::all();
        $umkm_id = $request->query('umkm_id');
        return view('siap_produk.edit', compact('produk', 'umkms', 'umkm_id'));
    }

    public function update(UpdateProdukRequest $request, Siap_Produk $produk)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $produk->update($data);

        if ($request->has('redirect_umkm_id')) {
            return redirect()->route('admin.umkm.produk.index', $request->redirect_umkm_id)->with('success', 'Data Produk berhasil diubah.');
        }

        return redirect()->route('produk.index')->with('success', 'Data Produk berhasil diubah.');
    }

    public function destroy(Request $request, Siap_Produk $produk)
    {
        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }
        $umkmId = $produk->umkm_id;
        $produk->delete();

        return redirect()->route('admin.umkm.produk.index', $umkmId)->with('success', 'Data Produk berhasil dihapus.');
    }
}

