<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Guest yang mengakses halaman utama diarahkan ke halaman login.
     */
    public function test_home_redirects_guest_to_login(): void
    {
        $response = $this->get('/');

        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    /**
     * Halaman login dapat diakses dan mengembalikan status 200.
     */
    public function test_login_page_returns_successful_response(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('aJogjaPOS');
    }

    /**
     * Rute terproteksi menolak akses guest dan mengarahkan ke login.
     */
    public function test_protected_routes_require_authentication(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/kasir')->assertRedirect('/login');
        $this->get('/pesanan')->assertRedirect('/login');
        $this->get('/riwayat')->assertRedirect('/login');
    }
}
