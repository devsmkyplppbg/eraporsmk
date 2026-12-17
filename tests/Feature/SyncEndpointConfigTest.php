<?php

namespace Tests\Feature;

use Tests\TestCase;

class SyncEndpointConfigTest extends TestCase
{
    public function test_alamat_server_erapor_harus_diatur(): void
    {
        config(['erapor.api_url' => null, 'erapor.dashboard_url' => null]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('ERAPOR_API_URL');
        erapor_url('api_url');
    }

    public function test_alamat_server_erapor_dari_config(): void
    {
        config(['erapor.api_url' => 'https://sync.example.test/api/v8/dapodik/']);

        $this->assertSame('https://sync.example.test/api/v8/dapodik/', erapor_url('api_url'));
    }

    public function test_cek_update_tanpa_url_tidak_memanggil_server(): void
    {
        config(['erapor.version_url' => null]);

        $this->assertFalse(cekUpdate());
    }
}
