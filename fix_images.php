<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

App\Models\Umkm::where('foto', 'like', 'http%')->update(['foto' => '']);
App\Models\Produk::where('foto', 'like', 'http%')->update(['foto' => '']);
App\Models\Mitra::where('logo', 'like', 'http%')->update(['logo' => '']);

// Also just in case:
App\Models\Katalog::where('cover_image', 'like', 'http%')->update(['cover_image' => null]);

echo "Images fixed.\n";
