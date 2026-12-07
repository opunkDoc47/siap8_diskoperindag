<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Create the application, memaksa nilai env yang benar sebelum boot.
     *
     * Di lingkungan Git Bash/Windows, nilai lama dari shell (mis. SESSION_PATH=/)
     * ikut terbawa ke $_SERVER dan tidak bisa dioverride oleh PHPUnit (yang hanya
     * mengubah putenv/$_ENV). Karena Laravel membaca $_SERVER lebih dulu, kita
     * paksa di sini agar APP_ENV=testing dan session cookie path tetap valid.
     *
     * Penting: tes memakai database MySQL terpisah (db_siap_test) karena pdo_sqlite
     * tidak tersedia di lingkungan ini. Dengan begini RefreshDatabase di tes tidak
     * pernah menghapus/mengosongkan data database pengembangan (db_siap).
     */
    public function createApplication()
    {
        $_SERVER['APP_ENV'] = 'testing';
        $_SERVER['SESSION_PATH'] = '/';
        $_SERVER['DB_CONNECTION'] = 'mysql';
        $_SERVER['DB_DATABASE'] = 'db_siap_test';

        // Pada Laravel 9/10 method induk createApplication() masih abstrak,
        // jadi boot aplikasi dilakukan manual di sini.
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        return $app;
    }
}
