<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PendingStudentsTest extends TestCase
{
    private const KELAS = '00000000-0000-4000-8000-000000000001';
    private const MAPEL = '00000000-0000-4000-8000-000000000002';
    private const PKL = '00000000-0000-4000-8000-000000000003';
    private const PERIODE = '2026/2027 Ganjil';

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'pending_test', 'database.connections.pending_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ], 'cache.default' => 'array']);
        DB::connection()->getPdo()->exec(<<<'SQL'
            ATTACH DATABASE ':memory:' AS ref;
            CREATE TABLE ref.semester (semester_id TEXT PRIMARY KEY, nama TEXT);
            CREATE TABLE roles (id INTEGER PRIMARY KEY, name TEXT);
            CREATE TABLE teams (id INTEGER PRIMARY KEY, name TEXT);
            CREATE TABLE role_user (user_id TEXT, role_id INTEGER, user_type TEXT, team_id INTEGER, created_at TEXT, updated_at TEXT);
            CREATE TABLE rombongan_belajar (rombongan_belajar_id TEXT PRIMARY KEY, sekolah_id TEXT, semester_id TEXT, nama TEXT, tingkat INTEGER, guru_id TEXT, deleted_at TEXT);
            CREATE TABLE pembelajaran (pembelajaran_id TEXT PRIMARY KEY, rombongan_belajar_id TEXT, semester_id TEXT, sekolah_id TEXT, guru_id TEXT, guru_pengajar_id TEXT, kelompok_id INTEGER, no_urut INTEGER, mata_pelajaran_id INTEGER, deleted_at TEXT);
            CREATE TABLE peserta_didik (peserta_didik_id TEXT PRIMARY KEY, nama TEXT, sekolah_id TEXT, deleted_at TEXT);
            CREATE TABLE anggota_rombel (anggota_rombel_id TEXT PRIMARY KEY, peserta_didik_id TEXT, rombongan_belajar_id TEXT, semester_id TEXT, sekolah_id TEXT, deleted_at TEXT);
            CREATE TABLE nilai_akhir (anggota_rombel_id TEXT, pembelajaran_id TEXT, nilai INTEGER, deleted_at TEXT);
            CREATE TABLE praktik_kerja_lapangan (pkl_id TEXT PRIMARY KEY, rombongan_belajar_id TEXT, semester_id TEXT, sekolah_id TEXT);
            CREATE TABLE pd_pkl (peserta_didik_id TEXT, pkl_id TEXT);
            CREATE TABLE tp_pkl (tp_pkl_id TEXT PRIMARY KEY, tp_id TEXT, pkl_id TEXT);
            CREATE TABLE nilai_pkl (peserta_didik_id TEXT, pkl_id TEXT, tp_id TEXT, nilai INTEGER);
            INSERT INTO ref.semester VALUES ('20261','2026/2027 Ganjil'),('20252','2025/2026 Genap');
            INSERT INTO teams VALUES (1,'2026/2027 Ganjil'),(2,'2025/2026 Genap');
            INSERT INTO roles VALUES (1,'guru');
            INSERT INTO peserta_didik VALUES ('a','ANI','sekolah',NULL),('b','BUDI','sekolah',NULL),('c','CITRA','sekolah',NULL),('d','DEWI','sekolah',NULL),('e','ELI','sekolah','deleted');
        SQL);
        DB::table('role_user')->insert(['user_id' => 'akun', 'user_type' => User::class, 'role_id' => 1, 'team_id' => 1]);
        DB::table('rombongan_belajar')->insert(['rombongan_belajar_id' => self::KELAS, 'sekolah_id' => 'sekolah', 'semester_id' => '20261', 'nama' => 'X DKV', 'tingkat' => 10]);
        foreach ([self::MAPEL => 1, self::PKL => 800001000] as $id => $mapel) {
            DB::table('pembelajaran')->insert(['pembelajaran_id' => $id, 'rombongan_belajar_id' => self::KELAS, 'sekolah_id' => 'sekolah', 'semester_id' => '20261', 'kelompok_id' => 1, 'no_urut' => 1, 'mata_pelajaran_id' => $mapel, ($id === self::PKL ? 'guru_pengajar_id' : 'guru_id') => 'guru']);
        }
        $this->signIn();
    }

    private function signIn(string $guru = 'guru', string $sekolah = 'sekolah'): void
    {
        Sanctum::actingAs(new User(['user_id' => 'akun', 'sekolah_id' => $sekolah, 'guru_id' => $guru]));
    }

    private function daftar(string $mapel, string $semester = '20261')
    {
        return $this->getJson('/api/dashboard/siswa-belum-dinilai?'.http_build_query([
            'semester_id' => $semester, 'rombongan_belajar_id' => self::KELAS, 'pembelajaran_id' => $mapel,
        ]));
    }

    private function rekap(string $mapel): array
    {
        $response = $this->postJson('/api/dashboard', ['periode_aktif' => self::PERIODE, 'semester_id' => '20261'])->assertOk();
        return collect($response->json('pembelajaran'))->firstWhere('pembelajaran_id', $mapel);
    }

    public function test_daftar_dan_rekap_membedakan_nilai_nol_dari_belum_dinilai(): void
    {
        foreach (['a', 'b', 'c', 'e'] as $id) {
            DB::table('anggota_rombel')->insert(['anggota_rombel_id' => $id, 'peserta_didik_id' => $id, 'rombongan_belajar_id' => self::KELAS, 'semester_id' => '20261', 'sekolah_id' => 'sekolah']);
        }
        DB::table('nilai_akhir')->insert([
            ['anggota_rombel_id' => 'a', 'pembelajaran_id' => self::MAPEL, 'nilai' => 0, 'deleted_at' => null],
            ['anggota_rombel_id' => 'b', 'pembelajaran_id' => self::PKL, 'nilai' => 87, 'deleted_at' => null],
            ['anggota_rombel_id' => 'c', 'pembelajaran_id' => self::MAPEL, 'nilai' => 80, 'deleted_at' => 'deleted'],
        ]);
        $rekap = $this->rekap(self::MAPEL);
        $this->assertSame([1, 3], [$rekap['pd_dinilai'], $rekap['pd']]);
        $this->daftar(self::MAPEL)->assertOk()->assertExactJson(['siswa' => [
            ['peserta_didik_id' => 'b', 'nama' => 'BUDI'], ['peserta_didik_id' => 'c', 'nama' => 'CITRA'],
        ]]);
        foreach (['b', 'c'] as $id) {
            DB::table('nilai_akhir')->insert(['anggota_rombel_id' => $id, 'pembelajaran_id' => self::MAPEL, 'nilai' => 80]);
        }
        $this->daftar(self::MAPEL)->assertOk()->assertExactJson(['siswa' => []]);
    }

    public function test_pkl_menghitung_siswa_unik_dan_hanya_nilai_dari_penempatan_yang_sesuai(): void
    {
        foreach (['lama' => '20252', 'aktif' => '20261', 'kedua' => '20261'] as $id => $semester) {
            DB::table('praktik_kerja_lapangan')->insert(['pkl_id' => $id, 'rombongan_belajar_id' => self::KELAS, 'semester_id' => $semester, 'sekolah_id' => 'sekolah']);
        }
        foreach ([['a','aktif'], ['a','kedua'], ['b','aktif'], ['b','lama'], ['d','lama']] as [$pd, $pkl]) {
            DB::table('pd_pkl')->insert(['peserta_didik_id' => $pd, 'pkl_id' => $pkl]);
        }
        DB::table('tp_pkl')->insert([['tp_pkl_id' => 'tp-1', 'tp_id' => 'tp-a', 'pkl_id' => 'kedua'], ['tp_pkl_id' => 'tp-2', 'tp_id' => 'tp-b', 'pkl_id' => 'lama']]);
        DB::table('nilai_pkl')->insert([['peserta_didik_id' => 'a', 'pkl_id' => 'kedua', 'tp_id' => 'tp-a', 'nilai' => 0], ['peserta_didik_id' => 'b', 'pkl_id' => 'lama', 'tp_id' => 'tp-b', 'nilai' => 92]]);
        $rekap = $this->rekap(self::PKL);
        $this->assertSame([1, 2], [$rekap['pd_pkl_dinilai'], $rekap['pd_pkl_count']]);
        $this->daftar(self::PKL)->assertOk()->assertExactJson(['siswa' => [['peserta_didik_id' => 'b', 'nama' => 'BUDI']]]);
    }

    public function test_daftar_terbatas_pada_guru_sekolah_dan_periode_penugasan(): void
    {
        $this->daftar(self::MAPEL, '20252')->assertForbidden();
        $this->signIn('lain');
        $this->daftar(self::MAPEL)->assertNotFound();
        $this->signIn('guru', 'sekolah-lain');
        $this->daftar(self::MAPEL)->assertNotFound();
    }
}
