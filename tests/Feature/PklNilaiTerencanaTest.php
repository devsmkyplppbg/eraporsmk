<?php

namespace Tests\Feature;

use App\Models\NilaiPkl;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PklNilaiTerencanaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'pkl_test', 'database.connections.pkl_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ]]);

        DB::connection()->getPdo()->exec(<<<'SQL'
            CREATE TABLE tp_pkl (tp_pkl_id TEXT PRIMARY KEY, tp_id TEXT, pkl_id TEXT);
            CREATE TABLE nilai_pkl (
                nilai_pkl_id TEXT PRIMARY KEY, peserta_didik_id TEXT, pkl_id TEXT, tp_id TEXT,
                nilai INTEGER, deskripsi TEXT
            );
            INSERT INTO tp_pkl VALUES ('a', 'tp-rencana', 'pkl-a');
            INSERT INTO nilai_pkl VALUES ('n1', 'pd-a', 'pkl-a', 'tp-rencana', 85, 'Baik');
            INSERT INTO nilai_pkl VALUES ('n2', 'pd-a', 'pkl-a', 'tp-dihapus', 90, 'Lama');
        SQL);
    }

    public function test_nilai_tanpa_tp_rencana_tidak_ikut_tercetak_atau_terhitung(): void
    {
        $this->assertSame(['tp-rencana'], NilaiPkl::where('pkl_id', 'pkl-a')->terencana()->pluck('tp_id')->all());
        $this->assertSame(2, NilaiPkl::where('pkl_id', 'pkl-a')->count());
    }

    public function test_label_cetak_selalu_nuptk_bukan_nip(): void
    {
        $this->assertSame('NUPTK. 123456', label_nip_nuptk((object) ['nuptk' => '123456', 'nip' => '999']));
        $this->assertSame('NUPTK. -', label_nip_nuptk((object) ['nuptk' => null, 'nip' => '999']));
        $this->assertSame('NUPTK. -', label_nip_nuptk(null));
    }
}
