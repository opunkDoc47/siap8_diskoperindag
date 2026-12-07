<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic test example.
     */
    public function test_the_application_shows_web_diskoperindag_at_root(): void
    {
        $response = $this->get('/');

        $response->assertOk();
    }

    public function test_the_application_shows_marketplace_at_siap_umkm_prefix(): void
    {
        $response = $this->get('/siap-umkm');

        $response->assertOk()
            ->assertSee('SIAP UMKM');
    }
}
