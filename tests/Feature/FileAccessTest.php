<?php

namespace Tests\Feature;

use Tests\TestCase;

class FileAccessTest extends TestCase
{
    public function test_download_and_print_require_token(): void
    {
        $this->get('/downloads/template-tp')->assertStatus(401);
        $this->get('/cetak/sertifikat/1/1')->assertStatus(401);
        $this->get('/downloads/backup/backup/rapor.zip')->assertStatus(401);
    }

    public function test_security_headers_present(): void
    {
        $this->get('/up')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }
}
