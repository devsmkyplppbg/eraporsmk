<?php

namespace Tests\Feature;

use Tests\TestCase;

class SyncPayloadTest extends TestCase
{
    // Payload sinkronisasi rusak/terpotong dulu berakhir 500 dari gzuncompress(); sekarang NULL untuk dipetakan ke 422.
    public function test_corrupt_sync_payload_returns_null_instead_of_throwing(): void
    {
        $this->assertNull(prepare_receive('bukan-payload'));
    }
}
