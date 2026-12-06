<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_menampilkan_form_pelaporan_publik(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Lapor Kerusakan')
            ->assertSee('tanpa perlu login')
            ->assertSee('Login Admin');
    }
}
