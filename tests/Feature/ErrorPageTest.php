<?php

namespace Tests\Feature;

use Tests\TestCase;

class ErrorPageTest extends TestCase
{
    public function test_unknown_page_renders_custom_not_found_view(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('404 — Halaman Tidak Ditemukan')
            ->assertSee('Kembali ke Beranda');
    }
}
