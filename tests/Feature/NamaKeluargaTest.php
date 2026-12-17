<?php

namespace Tests\Feature;

use Tests\TestCase;

class NamaKeluargaTest extends TestCase
{
    public function test_nama_orang_tua_kosong_tidak_dicetak_sebagai_angka(): void
    {
        $this->assertSame('-', nama_keluarga('0'));
        $this->assertSame('-', nama_keluarga(''));
        $this->assertSame('-', nama_keluarga(null));
        $this->assertSame('-', nama_keluarga(' - '));
        $this->assertSame('SUSYANTI', nama_keluarga('susyanti'));
    }
}
