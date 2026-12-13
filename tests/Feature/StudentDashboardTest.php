<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class StudentDashboardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'student_test', 'database.connections.student_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ], 'cache.default' => 'array']);

        DB::connection()->getPdo()->exec(<<<'SQL'
            ATTACH DATABASE ':memory:' AS ref;
            CREATE TABLE ref.semester (semester_id TEXT PRIMARY KEY, nama TEXT, periode_aktif INTEGER);
            CREATE TABLE ref.agama (agama_id INTEGER PRIMARY KEY, nama TEXT);
            CREATE TABLE ref.pekerjaan (pekerjaan_id INTEGER PRIMARY KEY, nama TEXT);
            CREATE TABLE teams (id INTEGER PRIMARY KEY, name TEXT);
            CREATE TABLE roles (id INTEGER PRIMARY KEY, name TEXT);
            CREATE TABLE role_user (user_id TEXT, role_id INTEGER, user_type TEXT, team_id INTEGER, created_at TEXT, updated_at TEXT);
            CREATE TABLE sekolah (sekolah_id TEXT PRIMARY KEY, nama TEXT, npsn TEXT);
            CREATE TABLE peserta_didik (
                peserta_didik_id TEXT PRIMARY KEY, sekolah_id TEXT, nama TEXT, no_induk TEXT, nisn TEXT, nik TEXT,
                jenis_kelamin TEXT, tempat_lahir TEXT, tanggal_lahir TEXT, agama_id INTEGER, alamat TEXT, rt TEXT, rw TEXT,
                desa_kelurahan TEXT, kecamatan TEXT, kode_pos TEXT, no_hp TEXT, no_telp TEXT, email TEXT, nama_ayah TEXT,
                nama_ibu TEXT, kerja_ayah INTEGER, kerja_ibu INTEGER, nama_wali TEXT, kerja_wali INTEGER, telp_wali TEXT,
                photo TEXT, sekolah_asal TEXT, diterima TEXT, deleted_at TEXT
            );
            CREATE TABLE guru (guru_id TEXT PRIMARY KEY, nama TEXT, gelar_depan TEXT, gelar_belakang TEXT, deleted_at TEXT);
            CREATE TABLE rombongan_belajar (
                rombongan_belajar_id TEXT PRIMARY KEY, sekolah_id TEXT, semester_id TEXT, nama TEXT, tingkat INTEGER,
                jenis_rombel INTEGER, guru_id TEXT, deleted_at TEXT
            );
            CREATE TABLE anggota_rombel (
                anggota_rombel_id TEXT PRIMARY KEY, peserta_didik_id TEXT, rombongan_belajar_id TEXT, semester_id TEXT,
                sekolah_id TEXT, deleted_at TEXT
            );
            INSERT INTO ref.semester VALUES ('20261', '2026/2027 Ganjil', 1);
            INSERT INTO teams VALUES (1, '2026/2027 Ganjil');
            INSERT INTO roles VALUES (1, 'siswa');
            INSERT INTO ref.agama VALUES (1, 'Islam');
            INSERT INTO ref.pekerjaan VALUES (1, 'Petani'), (2, 'Guru');
            INSERT INTO sekolah VALUES ('school-a', 'SMK Negeri 1', '12345678');
            INSERT INTO peserta_didik VALUES (
                'pd-a', 'school-a', 'ANI', '001', '123', '6401010101010001', 'L', 'Samarinda', '2010-01-02', 1,
                'Jalan Pendidikan', '01', '02', 'Desa Maju', 'Kecamatan Baru', '75111', '08123456789', '0541123456',
                'ani@example.test', 'Budi', 'Siti', 1, 2, 'Budi', 1, '081200000000', 'foto/ani.jpg', 'SMP Negeri 1',
                '2023-07-10', NULL
            );
            INSERT INTO guru VALUES ('guru-a', 'Wali', '', '', NULL);
            INSERT INTO rombongan_belajar VALUES ('rombel-a', 'school-a', '20261', 'X RPL 1', 10, 1, 'guru-a', NULL);
            INSERT INTO anggota_rombel VALUES ('anggota-a', 'pd-a', 'rombel-a', '20261', 'school-a', NULL);
        SQL);

        DB::table('role_user')->insert(['user_id' => 'akun-a', 'user_type' => User::class, 'role_id' => 1, 'team_id' => 1]);
    }

    public function test_siswa_melihat_data_dirinya_sendiri(): void
    {
        Sanctum::actingAs(new User([
            'user_id' => 'akun-a',
            'peserta_didik_id' => 'pd-a',
            'sekolah_id' => 'school-a',
        ]));

        $response = $this->postJson('/api/dashboard', [
            'periode_aktif' => '2026/2027 Ganjil',
            'semester_id' => '20261',
            'sekolah_id' => 'school-a',
            'peserta_didik_id' => 'pd-lain',
        ])->assertOk();

        $response->assertJsonPath('siswa.peserta_didik_id', 'pd-a');
        $response->assertJsonPath('siswa.nama', 'ANI');
        $response->assertJsonPath('siswa.nisn', '123');
        $response->assertJsonPath('siswa.kelas', 'X RPL 1');
        $response->assertJsonPath('siswa.wali_kelas', 'WALI');
        $response->assertJsonPath('siswa.ayah.nama', 'Budi');
        $response->assertJsonPath('siswa.ibu.pekerjaan', 'Guru');
        $response->assertJsonPath('siswa.sekolah.npsn', '12345678');
    }

    public function test_siswa_tanpa_data_peserta_didik_mendapat_respons_kosong(): void
    {
        Sanctum::actingAs(new User([
            'user_id' => 'akun-a',
            'peserta_didik_id' => null,
            'sekolah_id' => 'school-a',
        ]));

        $this->postJson('/api/dashboard', [
            'periode_aktif' => '2026/2027 Ganjil',
            'semester_id' => '20261',
        ])->assertOk()->assertExactJson(['siswa' => null]);
    }
}
