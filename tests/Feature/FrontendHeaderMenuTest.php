<?php

namespace Tests\Feature;

use Tests\TestCase;

class FrontendHeaderMenuTest extends TestCase
{
    public function test_frontend_header_contains_berita_kontak_and_notifikasi_menus(): void
    {
        $response = $this->get('/berita');

        $response->assertStatus(200);
        $response->assertSee(route('frontend.berita'));
        $response->assertSee(route('frontend.kontak'));
        $response->assertSee(route('frontend.notifikasi'));
        $response->assertSee('Berita');
        $response->assertSee('Kontak');
        $response->assertSee('Notifikasi');
    }

    public function test_berita_kontak_and_notifikasi_pages_return_successful_response(): void
    {
        $this->get('/berita')->assertStatus(200);
        $this->get('/kontak')->assertStatus(200);
        $this->get('/notifikasi')->assertStatus(200);
    }
}
