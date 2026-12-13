<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    // Halaman muka membaca tabel settings; jalur bebas basis data yang layak diuji adalah health check.
    public function test_health_endpoint_responds(): void
    {
        $this->get('/up')->assertStatus(200);
    }
}
