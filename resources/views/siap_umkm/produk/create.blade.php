@extends('siap_layouts.umkm')

@php
    $isOffTaker = isset($umkm) && $umkm->isOffTaker();
    $portalPrefix = $isOffTaker ? 'offtaker.' : 'umkm.';
@endphp

@section('title', 'Tambah Produk Baru - Dashboard ' . ($isOffTaker ? 'Off-taker' : 'UMKM'))

@section('content')
    <!-- Header -->
    <div class="flex items-center justify-between gap-4">
        <div>
            <a href="{{ route($portalPrefix . 'produk.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-primary hover:underline mb-1">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                Kembali ke Produk Saya
            </a>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
                Ajukan Produk Baru
            </h2>
            <p class="text-xs sm:text-sm text-on-surface-variant">
                Lengkapi informasi produk usaha Anda. Produk yang diajukan akan diverifikasi oleh admin DISKOPERINDAG sebelum dipublikasikan di katalog SIAP UMKM.
            </p>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 shadow-sm border border-outline-variant/30 w-full">
        <div class="mb-6 bg-blue-50/80 border border-blue-200 text-blue-900 rounded-xl p-3.5 flex items-start gap-2.5 text-xs">
            <span class="material-symbols-outlined text-blue-600 text-[20px] shrink-0 mt-0.5">verified_user</span>
            <div>
                <p class="font-bold text-blue-950">Alur Pengajuan & Verifikasi Produk</p>
                <p class="text-blue-800 text-[11px] mt-0.5">Produk baru yang diajukan akan berstatus <strong>Menunggu Verifikasi</strong> dan akan otomatis tampil di katalog publik setelah disetujui oleh admin DISKOPERINDAG.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 bg-red-50 text-red-700 p-4 rounded-xl border border-red-200">
                <div class="font-bold mb-1 flex items-center gap-2 text-sm">
                    <span class="material-symbols-outlined text-[18px]">error</span>
                    Terjadi Kesalahan Pengisian Form:
                </div>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route($portalPrefix . 'produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <input type="hidden" name="redirect_to" value="produk" />

            <!-- Nama Produk -->
            <div>
                <label class="block text-xs font-bold text-on-surface mb-1">
                    Nama Produk <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" required
                    placeholder="Contoh: Kopi Robusta Asli Senaru 250gr"
                    class="w-full px-4 py-2.5 bg-surface text-sm rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
            </div>

            <!-- Kategori, Satuan, Harga & Stok -->
            <div class="grid grid-cols-1 {{ $isOffTaker ? 'sm:grid-cols-2 lg:grid-cols-4' : 'sm:grid-cols-2' }} gap-4">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-bold text-on-surface">
                            Kategori Produk <span class="text-red-500">*</span>
                        </label>
                        @if($isOffTaker)
                            <a href="{{ route('offtaker.kategori.index') }}" class="text-[11px] font-bold text-primary hover:underline">+ Buat Kategori</a>
                        @endif
                    </div>
                    <select name="kategori" required
                        class="w-full px-4 py-2.5 bg-surface text-sm rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none cursor-pointer">
                        <option value="" disabled {{ old('kategori') ? '' : 'selected' }}>Pilih Kategori Produk</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ old('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>

                @if($isOffTaker)
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1">
                            Satuan Barang <span class="text-red-500">*</span>
                        </label>
                        <select name="satuan" id="satuanSelect" required onchange="document.getElementById('hargaSatuanLabel').innerText = this.value"
                            class="w-full px-4 py-2.5 bg-surface text-sm rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none cursor-pointer">
                            @foreach(['Kg', 'Gram', 'Ons', 'Liter', 'Ikat', 'Pcs', 'Bungkus', 'Pack', 'Dus / Box', 'Karung', 'Ton', 'Unit'] as $sat)
                                <option value="{{ $sat }}" {{ old('satuan', 'Kg') == $sat ? 'selected' : '' }}>{{ $sat }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-bold text-on-surface mb-1">
                        @if($isOffTaker)
                            Harga per <span id="hargaSatuanLabel">{{ old('satuan', 'Kg') }}</span> (Rp) <span class="text-red-500">*</span>
                        @else
                            Harga Produk (Rp) <span class="text-red-500">*</span>
                        @endif
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-outline">Rp</span>
                        <input type="number" name="harga" value="{{ old('harga') }}" required min="0" placeholder="16000"
                            class="w-full pl-10 pr-4 py-2.5 bg-surface text-sm rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
                    </div>
                </div>

                @if($isOffTaker)
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1">
                            Stok Tersedia <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="stok" value="{{ old('stok', 0) }}" required min="0" placeholder="100"
                            class="w-full px-4 py-2.5 bg-surface text-sm rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
                    </div>
                @endif
            </div>

            <!-- Deskripsi Produk -->
            <div>
                <label class="block text-xs font-bold text-on-surface mb-1">
                    Deskripsi Lengkap Produk
                </label>
                <textarea name="deskripsi" rows="4" placeholder="Jelaskan keunggulan, bahan baku, berat bersih, varian rasa, atau cara penyajian..."
                    class="w-full px-4 py-2.5 bg-surface text-sm rounded-xl border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none">{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Foto Produk -->
            <div>
                <label class="block text-xs font-bold text-on-surface mb-1">
                    Foto Produk <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center gap-4 p-4 bg-surface rounded-xl border-2 border-dashed border-outline-variant/60">
                    <div class="w-16 h-16 rounded-xl bg-surface-container flex items-center justify-center text-outline shrink-0 overflow-hidden" id="photoPreviewBox">
                        <span class="material-symbols-outlined text-[32px]" id="defaultPhotoIcon">add_photo_alternate</span>
                        <img id="photoPreviewImg" class="w-full h-full object-cover hidden" alt="Preview Foto" />
                    </div>
                    <div class="flex-1">
                        <input type="file" name="foto" id="fotoInput" accept="image/jpeg,image/png,image/jpg,image/webp" required
                            class="w-full text-xs text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-secondary-container file:text-on-secondary-container hover:file:bg-secondary-fixed-dim cursor-pointer" />
                        <p class="text-[11px] text-on-surface-variant mt-1">Format: JPG, PNG, WEBP (Maksimal 1MB). Gunakan foto produk yang terang dan menarik.</p>
                    </div>
                </div>
            </div>

            <!-- Sertifikasi & Legalitas -->
            <div class="pt-4 border-t border-outline-variant/30">
                <h4 class="text-xs font-bold text-primary mb-3 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">verified</span>
                    Sertifikasi &amp; Izin Edar Produk (Opsional)
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-semibold text-on-surface mb-1">Nomor Sertifikat Halal</label>
                        <input type="text" name="no_halal" value="{{ old('no_halal') }}" placeholder="Contoh: ID5211000..."
                            class="w-full px-3.5 py-2 text-xs bg-surface rounded-xl border border-outline-variant focus:border-primary outline-none" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-on-surface mb-1">Nomor P-IRT</label>
                        <input type="text" name="no_pirt" value="{{ old('no_pirt') }}" placeholder="Contoh: P-IRT 206520..."
                            class="w-full px-3.5 py-2 text-xs bg-surface rounded-xl border border-outline-variant focus:border-primary outline-none" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-on-surface mb-1">Nomor BPOM</label>
                        <input type="text" name="no_bpom" value="{{ old('no_bpom') }}" placeholder="Contoh: MD 22450..."
                            class="w-full px-3.5 py-2 text-xs bg-surface rounded-xl border border-outline-variant focus:border-primary outline-none" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-on-surface mb-1">Nomor HKI / Merk Terdaftar</label>
                        <input type="text" name="no_hki" value="{{ old('no_hki') }}" placeholder="Contoh: IDM000..."
                            class="w-full px-3.5 py-2 text-xs bg-surface rounded-xl border border-outline-variant focus:border-primary outline-none" />
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 flex items-center justify-end gap-3 border-t border-outline-variant/30">
                <a href="{{ route($portalPrefix . 'produk.index') }}" class="px-5 py-2.5 text-xs font-bold text-on-surface-variant hover:bg-surface-container rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 text-xs font-bold text-white bg-primary hover:bg-primary-container rounded-xl shadow-md transition-all active:scale-95">
                    Simpan &amp; Tampilkan Produk
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('fotoInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const img = document.getElementById('photoPreviewImg');
                const icon = document.getElementById('defaultPhotoIcon');
                img.src = event.target.result;
                img.classList.remove('hidden');
                icon.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
