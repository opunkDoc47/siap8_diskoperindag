@extends('siap_layouts.marketplace')

@section('title', 'Keranjang Belanja - SIAP UMKM KLU')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="font-headline text-2xl font-extrabold text-on-surface">Keranjang Belanja</h1>
            <p class="text-xs sm:text-sm text-on-surface-variant">Periksa daftar bahan baku sebelum mengajukan pesanan ke Off-taker.</p>
        </div>
        <a href="{{ route('marketplace.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-primary hover:underline">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span> Lanjut Cari Produk
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-3 text-xs font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 rounded-xl p-3 text-xs font-semibold">{{ session('error') }}</div>
    @endif

    @if(empty($groupedItems))
        <div class="bg-white rounded-2xl border border-surface-variant p-12 text-center">
            <span class="material-symbols-outlined text-[52px] text-outline-variant mb-2">shopping_cart</span>
            <h2 class="font-bold text-base text-on-surface">Keranjang Belanja Kosong</h2>
            <p class="text-xs text-on-surface-variant mt-1 mb-4">Pilih produk dari Off-taker di katalog untuk dimasukkan ke keranjang.</p>
            <a href="{{ route('marketplace.index') }}" class="inline-flex items-center gap-1.5 bg-primary text-white font-bold px-5 py-2.5 rounded-xl text-xs">
                Jelajahi Katalog Produk
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <!-- Daftar Item per Off-taker -->
            <div class="lg:col-span-2 space-y-4">
                @foreach($groupedItems as $group)
                    <div class="bg-white rounded-2xl border border-surface-variant overflow-hidden shadow-sm">
                        <div class="px-5 py-3 bg-surface-container-low border-b border-surface-variant flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px] text-primary">store</span>
                                <span class="font-bold text-sm text-on-surface">{{ $group['umkm']->nama_usaha ?? 'Off-taker' }}</span>
                                <span class="text-[11px] text-on-surface-variant">&bull; Kec. {{ $group['umkm']->kecamatan ?? '' }}</span>
                            </div>
                            <span class="text-xs font-bold text-primary">Subtotal: Rp {{ number_format($group['subtotal'], 0, ',', '.') }}</span>
                        </div>

                        <div class="divide-y divide-surface-variant/60">
                            @foreach($group['items'] as $row)
                                @php $p = $row['produk']; @endphp
                                <div class="p-4 space-y-3">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ \App\Helpers\FotoHelper::produk($p->foto) }}" alt="{{ $p->nama_produk }}" class="w-16 h-16 rounded-xl object-cover shrink-0 border border-surface-variant" />
                                            <div>
                                                <a href="{{ route('marketplace.show', [$p->id, $p->slug]) }}" class="font-bold text-sm text-on-surface hover:text-primary">{{ $p->nama_produk }}</a>
                                                <div class="text-xs text-primary font-bold mt-0.5">Rp {{ number_format($p->harga, 0, ',', '.') }} / {{ $p->satuan ?? 'unit' }}</div>
                                                <div class="text-[11px] text-on-surface-variant">Stok tersedia: {{ $p->stok }} {{ $p->satuan ?? 'unit' }}</div>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between sm:justify-end gap-3">
                                            <div class="text-right min-w-[90px]">
                                                <div class="text-xs font-extrabold text-on-surface">Rp {{ number_format($row['subtotal'], 0, ',', '.') }}</div>
                                            </div>

                                            <form action="{{ route('cart.remove', $p->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg" title="Hapus">
                                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <form action="{{ route('cart.update', $p->id) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 bg-surface-container-low/60 p-2.5 rounded-xl border border-surface-variant/60">
                                        @csrf
                                        @method('PATCH')
                                        <div class="flex items-center gap-2 shrink-0">
                                            <span class="text-[11px] font-semibold text-on-surface-variant">Qty:</span>
                                            <input type="number" name="jumlah" value="{{ $row['jumlah'] }}" min="1" max="{{ $p->stok }}"
                                                class="w-20 px-2.5 py-1.5 text-xs text-center rounded-lg border border-outline-variant bg-white" />
                                        </div>
                                        <input type="text" name="catatan" value="{{ $row['catatan'] ?? '' }}"
                                            placeholder="Keterangan item (opsional), misal: pilih yang matang, kemasan 5kg..."
                                            class="flex-1 px-3 py-1.5 text-xs rounded-lg border border-outline-variant bg-white" />
                                        <button type="submit" class="px-3 py-1.5 bg-primary text-white text-[11px] font-bold rounded-lg hover:bg-primary-dark transition shrink-0">
                                            Simpan
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Form Pengajuan Pesanan -->
            <div class="bg-white rounded-2xl border border-surface-variant p-5 shadow-sm space-y-4">
                <div>
                    <h3 class="font-extrabold text-base text-on-surface">Detail Pengiriman &amp; Pemesan</h3>
                    @if(!$pembeli)
                        <div class="mt-3 bg-surface-container-low border border-outline-variant/40 rounded-xl p-4 text-center space-y-3">
                            <p class="text-xs text-on-surface-variant">
                                Masuk terlebih dahulu (1 klik dengan Google, tanpa password) untuk mengajukan pesanan ini.
                            </p>
                            <a href="{{ route('pembeli.google', ['redirect' => route('cart.index')]) }}"
                                class="w-full inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-800 font-bold py-2.5 px-4 rounded-xl text-xs border border-slate-300 shadow-sm transition">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                                    <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                                </svg>
                                Masuk dengan Google (1 Klik)
                            </a>
                            <div class="text-[11px] text-on-surface-variant">
                                Sudah punya akun manual? <a href="{{ route('pembeli.login') }}" class="font-bold text-primary hover:underline">Masuk di sini</a>
                            </div>
                        </div>
                    @else
                        <p class="text-[11px] text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-lg p-2 mt-2">
                            Masuk sebagai <strong>{{ $pembeli->nama_usaha ?: $pembeli->nama_pic }}</strong> ({{ $pembeli->email }}).
                        </p>
                        @if(!$pembeli->isProfileComplete())
                            <p class="text-[11px] text-amber-800 bg-amber-50 border border-amber-200 rounded-lg p-2 mt-2">
                                Lengkapi data usaha, No. WA, dan alamat sekali saja &mdash; otomatis tersimpan untuk pesanan berikutnya.
                            </p>
                        @endif
                    @endif
                </div>

                @if($pembeli)
                <form action="{{ route('cart.checkout') }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold mb-1">Nama Usaha / Hotel / Restoran *</label>
                        <input type="text" name="nama_usaha_pemesan" value="{{ old('nama_usaha_pemesan', $pembeli->nama_usaha ?? '') }}" required placeholder="Contoh: Resto Sunset Gili"
                            class="w-full px-3 py-2 text-xs rounded-xl border border-outline-variant" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold mb-1">Nama Pemesan / PIC *</label>
                        <input type="text" name="nama_pemesan" value="{{ old('nama_pemesan', $pembeli->nama_pic ?? '') }}" required
                            class="w-full px-3 py-2 text-xs rounded-xl border border-outline-variant" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold mb-1">No. HP / WhatsApp *</label>
                        <input type="text" name="no_hp_pemesan" value="{{ old('no_hp_pemesan', $pembeli->no_hp ?? '') }}" required placeholder="08..."
                            class="w-full px-3 py-2 text-xs rounded-xl border border-outline-variant" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold mb-1">Alamat Pengantaran *</label>
                        <textarea name="alamat_pemesan" rows="2" required class="w-full px-3 py-2 text-xs rounded-xl border border-outline-variant">{{ old('alamat_pemesan', $pembeli->alamat ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold mb-1">Catatan (Opsional)</label>
                        <input type="text" name="catatan_pemesan" value="{{ old('catatan_pemesan') }}" placeholder="Contoh: Kirim jam 08.00 pagi via kapal..."
                            class="w-full px-3 py-2 text-xs rounded-xl border border-outline-variant" />
                    </div>

                    <div class="pt-3 border-t border-surface-variant flex items-center justify-between">
                        <span class="text-xs font-semibold text-on-surface-variant">Total Estimasi</span>
                        <span class="text-lg font-extrabold text-primary">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                    </div>

                    <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-3 rounded-xl text-xs sm:text-sm shadow-sm transition">
                        Ajukan Semua Pesanan
                    </button>
                </form>
                @endif
            </div>
        </div>
    @endif
@endsection
