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

    public function test_pekerjaan_orang_tua_tanpa_nama_dicetak_strip(): void
    {
        $this->assertSame('-', pekerjaan_keluarga(null, 'Tidak bekerja'));
        $this->assertSame('-', pekerjaan_keluarga('0', 'Petani'));
        $this->assertSame('-', pekerjaan_keluarga('', 'Petani'));
        $this->assertSame('-', pekerjaan_keluarga('SUSYANTI', null));
        $this->assertSame('-', pekerjaan_keluarga('SUSYANTI', ' - '));
        $this->assertSame('Petani', pekerjaan_keluarga('BUDI', 'Petani'));
    }
}
