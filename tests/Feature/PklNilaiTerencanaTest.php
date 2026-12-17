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
                nilai NUMERIC, deskripsi TEXT, created_at TEXT, updated_at TEXT
            );
            INSERT INTO tp_pkl VALUES ('a', 'tp-rencana', 'pkl-a');
            INSERT INTO nilai_pkl VALUES ('n1', 'pd-a', 'pkl-a', 'tp-rencana', 85, 'Baik', NULL, NULL);
            INSERT INTO nilai_pkl VALUES ('n2', 'pd-a', 'pkl-a', 'tp-dihapus', 90, 'Lama', NULL, NULL);
        SQL);
    }

    public function test_nilai_tanpa_tp_rencana_tidak_ikut_tercetak_atau_terhitung(): void
    {
        $this->assertSame(['tp-rencana'], NilaiPkl::where('pkl_id', 'pkl-a')->terencana()->pluck('tp_id')->all());
        $this->assertSame(2, NilaiPkl::where('pkl_id', 'pkl-a')->count());
    }

    public function test_nilai_desimal_diterima_dan_dicetak_ringkas(): void
    {
        $this->assertSame(85.5, NilaiPkl::angka('85,5'));
        $this->assertSame(85.5, NilaiPkl::angka('85.5'));
        $this->assertSame(85.56, NilaiPkl::angka(85.555));
        $this->assertSame(90.0, NilaiPkl::angka('90'));
        $this->assertSame('85,5', format_nilai(85.5));
        $this->assertSame('90', format_nilai(90));
    }

    public function test_nilai_kosong_atau_di_luar_rentang_tidak_disimpan(): void
    {
        foreach (['', null, 'abc', '-1', '100,01', '101', 120] as $nilai) {
            $this->assertNull(NilaiPkl::angka($nilai));
        }

        $request = ['nilai' => ['tp-rencana#pd-a' => '85,5']];
        $this->assertSame(85.5, NilaiPkl::angka($request['nilai']['tp-rencana#pd-a']));
    }

    public function test_simpan_nilai_desimal_lalu_dikosongkan_menghapus_nilai(): void
    {
        $this->simpan_nilai(['tp-rencana#pd-a' => '88,25']);
        $this->assertSame(88.25, (float) NilaiPkl::where(['peserta_didik_id' => 'pd-a', 'pkl_id' => 'pkl-a', 'tp_id' => 'tp-rencana'])->value('nilai'));

        $this->simpan_nilai(['tp-rencana#pd-a' => '', 'tp-rencana#pd-c' => '101']);
        $this->assertNull(NilaiPkl::where(['peserta_didik_id' => 'pd-a', 'pkl_id' => 'pkl-a', 'tp_id' => 'tp-rencana'])->first());
        $this->assertSame(0, NilaiPkl::where('peserta_didik_id', 'pd-c')->count());
    }

    private function simpan_nilai(array $nilai): void
    {
        $this->app->instance('request', \Illuminate\Http\Request::create('/api/praktik-kerja-lapangan/save', 'POST', [
            'aksi' => 'nilai',
            'pkl_id' => 'pkl-a',
            'nilai' => $nilai,
            'catatan' => [],
        ]));

        (new \App\Http\Controllers\PklController)->save();
    }

    public function test_label_cetak_selalu_nuptk_bukan_nip(): void
    {
        $this->assertSame('NUPTK. 123456', label_nip_nuptk((object) ['nuptk' => '123456', 'nip' => '999']));
        $this->assertSame('NUPTK. -', label_nip_nuptk((object) ['nuptk' => null, 'nip' => '999']));
        $this->assertSame('NUPTK. -', label_nip_nuptk(null));
        $this->assertSame('NIP. 197008221989031001', label_nip('197008221989031001'));
        $this->assertSame('NIP. -', label_nip('-'));
        $this->assertSame('NIP. -', label_nip(null));
    }
}
