@extends('siap_layouts.admin')

@section('title', 'Profil Saya')

@php
    $user = auth()->user();
    $avatarUrl = ($user && $user->profile_photo)
        ? Storage::url($user->profile_photo)
        : 'https://ui-avatars.com/api/?name=' . urlencode($user->name ?? 'Admin') . '&background=0f5132&color=fff';
    $displayName = $user->name ?? 'Admin';
    $displayUsername = $user->username ?? '-';
    $displayEmail = $user->email ?? '-';
    $displayRole = ucfirst($user->role ?? 'admin');
    $joinedAt = $user && $user->created_at ? $user->created_at->format('d M Y') : '-';
    $displayWhatsapp = $user->no_hp ?: config('app.admin_whatsapp');
@endphp

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <!-- Baris atas: judul + tombol ubah -->
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-4 mb-6">
            <div>
                <h1 class="font-headline-lg text-headline-lg font-bold text-on-surface">Profil Saya</h1>
                <p class="text-xs text-gray-500 mt-0.5">Kelola informasi akun administrator Anda</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="openProfileModal('photo')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 hover:border-gray-300 transition">
                    <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 0;">photo_camera</span>
                    Ubah Foto
                </button>
                <button type="button" onclick="openProfileModal('name')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 hover:border-gray-300 transition">
                    <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 0;">person</span>
                    Ubah Nama
                </button>
                <button type="button" onclick="openProfileModal('username')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 hover:border-gray-300 transition">
                    <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 0;">badge</span>
                    Ubah Username
                </button>
                <button type="button" onclick="openProfileModal('password')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 hover:border-gray-300 transition">
                    <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 0;">lock</span>
                    Ubah Password
                </button>
                <button type="button" onclick="openProfileModal('whatsapp')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-green-200 text-xs font-semibold text-green-700 bg-green-50 hover:bg-green-100 hover:border-green-300 transition">
                    <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 0;">chat</span>
                    Ubah No. WhatsApp
                </button>
            </div>
        </div>

        <!-- Informasi Profil -->
        <div class="flex flex-col items-center text-center">
            <img class="w-28 h-28 rounded-full object-cover border-4 border-primary/10 shadow-sm" src="{{ $avatarUrl }}" alt="Foto profil" />
            <h2 class="mt-4 font-headline-xl text-headline-xl font-bold text-on-surface">{{ $displayName }}</h2>
            <span class="mt-2 inline-flex items-center gap-1.5 text-[11px] font-semibold text-green-700 bg-green-50 border border-green-200 px-3 py-1 rounded-full">
                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                {{ $displayRole }}
            </span>
        </div>

        <!-- Detail Akun -->
        <div class="mt-6 border-t border-gray-100 pt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="flex items-start gap-3">
                <span class="w-9 h-9 rounded-lg bg-green-50 text-green-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 0;">person</span>
                </span>
                <div class="min-w-0">
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider">Nama</p>
                    <p class="text-sm font-semibold text-gray-800 break-words">{{ $displayName }}</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 0;">badge</span>
                </span>
                <div class="min-w-0">
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider">Username</p>
                    <p class="text-sm font-semibold text-gray-800 break-words">{{ $displayUsername }}</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="w-9 h-9 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 0;">mail</span>
                </span>
                <div class="min-w-0">
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider">Email</p>
                    <p class="text-sm font-semibold text-gray-800 break-all">{{ $displayEmail }}</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="w-9 h-9 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 0;">calendar_today</span>
                </span>
                <div class="min-w-0">
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider">Bergabung</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $joinedAt }}</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 0;">chat</span>
                </span>
                <div class="min-w-0">
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider">Nomor WhatsApp</p>
                    <p class="text-sm font-semibold text-gray-800 break-all">{{ $displayWhatsapp }}</p>
                    <p class="text-[11px] text-gray-400 mt-0.5">Nomor tujuan tombol "Chat WhatsApp Pendamping" untuk UMKM</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ubah Foto -->
<div id="modal-photo" class="hidden fixed inset-0 z-[70] flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" onclick="closeProfileModal('photo')"></div>
    <div class="relative bg-surface-container-lowest rounded-2xl shadow-xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-headline-md text-headline-md font-bold text-on-surface">Ubah Foto Profil</h3>
            <button type="button" onclick="closeProfileModal('photo')" class="p-1 text-on-surface-variant hover:bg-surface-container-low rounded-full transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
        <form action="{{ route('profil.update-photo') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="flex items-center gap-4 mb-4">
                <img id="photo-preview" src="{{ $avatarUrl }}" alt="Foto profil" class="w-16 h-16 rounded-full object-cover border border-gray-200 shrink-0">
                <input type="file" name="profile_photo" id="profile_photo" accept="image/*" required
                    class="block w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 cursor-pointer">
            </div>
            <p class="text-xs text-gray-500 mb-1">Format JPG, PNG, GIF, atau WebP. Maksimal 2 MB.</p>
            @error('profile_photo')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
            <div class="flex justify-end gap-2 mt-6">
                <button type="button" onclick="closeProfileModal('photo')" class="px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">Batal</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ubah Nama -->
<div id="modal-name" class="hidden fixed inset-0 z-[70] flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" onclick="closeProfileModal('name')"></div>
    <div class="relative bg-surface-container-lowest rounded-2xl shadow-xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-headline-md text-headline-md font-bold text-on-surface">Ubah Nama</h3>
            <button type="button" onclick="closeProfileModal('name')" class="p-1 text-on-surface-variant hover:bg-surface-container-low rounded-full transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
        <form action="{{ route('profil.update-name') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $displayName) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Masukkan nama lengkap">
                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex justify-end gap-2 mt-6">
                <button type="button" onclick="closeProfileModal('name')" class="px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">Batal</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ubah Username -->
<div id="modal-username" class="hidden fixed inset-0 z-[70] flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" onclick="closeProfileModal('username')"></div>
    <div class="relative bg-surface-container-lowest rounded-2xl shadow-xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-headline-md text-headline-md font-bold text-on-surface">Ubah Username</h3>
            <button type="button" onclick="closeProfileModal('username')" class="p-1 text-on-surface-variant hover:bg-surface-container-low rounded-full transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
        <form action="{{ route('profil.update-username') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Username Saat Ini</label>
                <input type="text" value="{{ $displayUsername }}" disabled class="w-full rounded-lg border border-gray-300 px-4 py-2 bg-surface-container-low text-on-surface-variant">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Username Baru <span class="text-red-500">*</span></label>
                <input type="text" name="username" value="{{ old('username', $displayUsername) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Masukkan username baru">
                @error('username')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex justify-end gap-2 mt-6">
                <button type="button" onclick="closeProfileModal('username')" class="px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">Batal</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ubah Nomor WhatsApp -->
<div id="modal-whatsapp" class="hidden fixed inset-0 z-[70] flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" onclick="closeProfileModal('whatsapp')"></div>
    <div class="relative bg-surface-container-lowest rounded-2xl shadow-xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-headline-md text-headline-md font-bold text-on-surface">Ubah Nomor WhatsApp</h3>
            <button type="button" onclick="closeProfileModal('whatsapp')" class="p-1 text-on-surface-variant hover:bg-surface-container-low rounded-full transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
        <form action="{{ route('profil.update-whatsapp') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp <span class="text-red-500">*</span></label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $displayWhatsapp) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Contoh: 6281234567890">
                <p class="text-xs text-gray-500 mt-1.5">Gunakan format internasional tanpa tanda <code>+</code>, contoh: <code>6281234567890</code>. Nomor ini dipakai untuk tombol "Chat WhatsApp Pendamping" di portal UMKM.</p>
                @error('no_hp')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex justify-end gap-2 mt-6">
                <button type="button" onclick="closeProfileModal('whatsapp')" class="px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">Batal</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ubah Password -->
<div id="modal-password" class="hidden fixed inset-0 z-[70] flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" onclick="closeProfileModal('password')"></div>
    <div class="relative bg-surface-container-lowest rounded-2xl shadow-xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-headline-md text-headline-md font-bold text-on-surface">Ubah Password</h3>
            <button type="button" onclick="closeProfileModal('password')" class="p-1 text-on-surface-variant hover:bg-surface-container-low rounded-full transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
        <form action="{{ route('profil.update-password') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Password Saat Ini <span class="text-red-500">*</span></label>
                <input type="password" name="current_password" required class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Masukkan password saat ini">
                @error('current_password')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru <span class="text-red-500">*</span></label>
                <input type="password" name="password" required class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Minimal 8 karakter">
                @error('password')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru <span class="text-red-500">*</span></label>
                <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-green-500 focus:border-green-500" placeholder="Ulangi password baru">
            </div>
            <div class="flex justify-end gap-2 mt-6">
                <button type="button" onclick="closeProfileModal('password')" class="px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">Batal</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openProfileModal(type) {
        var modal = document.getElementById('modal-' + type);
        if (modal) {
            modal.classList.remove('hidden');
        }
    }

    function closeProfileModal(type) {
        var modal = document.getElementById('modal-' + type);
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    // Tutup modal saat menekan tombol Escape (klik di luar modal sudah ditangani oleh backdrop masing-masing modal)
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('[id^="modal-"]:not(.hidden)').forEach(function (modal) {
                modal.classList.add('hidden');
            });
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        var input = document.getElementById('profile_photo');
        if (input) {
            input.addEventListener('change', function (e) {
                var file = e.target.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function (ev) {
                        document.getElementById('photo-preview').src = ev.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
@endpush
@endsection
