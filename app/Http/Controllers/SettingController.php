<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use App\Services\PasswordBawaan;
use App\Services\DumpPostgres;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use App\Models\Team;
use App\Models\Setting;
use App\Models\Semester;
use App\Models\Sekolah;
use App\Models\RombelEmpatTahun;
use App\Models\Ptk;
use App\Models\RombonganBelajar;
use App\Models\Kasek;
use App\Models\PesertaDidik;
use App\Models\Pembelajaran;
use App\Models\Ekstrakurikuler;
use App\Models\StatusPenilaian;
use Artisan;
use Storage;
use Config;
use File;

class SettingController extends Controller
{
    public function __construct(){
        $this->folder = strtolower(str_replace(' ', '-', config('app.name')));
    }
    public function index(){
        if(request()->data == 'backup'){
            if(!Storage::disk('local')->exists($this->folder)){
                Storage::disk('local')->makeDirectory($this->folder, 0777, true, true);
            }
            $files = File::allFiles(storage_path('app/private/'.$this->folder));
            $array = [];
            foreach($files as $file){
                $array[] = [
                    'fileName' => $this->folder.'/'.$file->getFilename(),
                    'fileSize' => $this->bytesToMB($file->getSize()),
                    'fileDate' => date('Y-m-d H:i:s', $file->getMTime()),
                ];
            }
            $data = [
                'files' => $array,
                'path' => base_path(),
                'folder' => $this->folder,
                'db' => [
                    'driver' => config('database.default'),
                    'host' => config('database.connections.'.config('database.default').'.host'),
                    'username' => config('database.connections.'.config('database.default').'.username'),
                ]
            ];
        } else {
            $sekolah = Sekolah::with(['kepala_sekolah' => function($query){
                $query->where('semester_id', request()->semester_id);
            }])->find(request()->sekolah_id);
            $get_rombel_4_tahun = RombelEmpatTahun::with(['rombongan_belajar'])->where('sekolah_id', request()->sekolah_id)->where('semester_id', request()->semester_id)->get();
            $rombel_4_tahun = RombelEmpatTahun::where('sekolah_id', request()->sekolah_id)->where('semester_id', request()->semester_id)->get();
            $plucked = $rombel_4_tahun->pluck('rombongan_belajar_id');
            $tendik = jenis_gtk('tendik')->all();
            $guru = jenis_gtk('guru')->all();
            $jenis_ptk = array_merge($tendik, $guru);
            $data = [
                'semester_id' => semester_id(),
                'semester' => Semester::whereHas('tahun_ajaran', function($query){
                    $query->where('periode_aktif', 1);
                })->orderBy('semester_id', 'DESC')->get(),
                'tanggal_rapor' => get_setting('tanggal_rapor', request()->sekolah_id, request()->semester_id),
                'tanggal_rapor_kelas_akhir' => get_setting('tanggal_rapor_kelas_akhir', request()->sekolah_id, request()->semester_id),
                'kepala_sekolah' => ($sekolah->kepala_sekolah) ? $sekolah->kepala_sekolah->guru_id : $sekolah->guru_id,
                'jabatan' => get_setting('jabatan', request()->sekolah_id, request()->semester_id),
                'zona' => get_setting('zona', request()->sekolah_id),
                'data_guru' => Ptk::where(function($query) use ($jenis_ptk){
                    $query->where('sekolah_id', request()->sekolah_id);
                    $query->whereIn('jenis_ptk_id', $jenis_ptk);
                    $query->whereDoesntHave('ptk_keluar', function($query){
                        $query->where('semester_id', request()->semester_id);
                    });
                })->select('guru_id', 'nama', 'gelar_depan', 'gelar_belakang')->orderBy('nama')->get(),
                'data_rombel' => RombonganBelajar::where(function($query){
                    $query->where('jenis_rombel', 1);
                    $query->where('sekolah_id', request()->sekolah_id);
                    $query->where('semester_id', request()->semester_id);
                    $query->whereIn('tingkat', [11, 12, 13]);
                })->select('rombongan_belajar_id', 'nama')->get(),
                'rombel_4_tahun' => $plucked->all(),
                'url_dapodik' => get_setting('url_dapodik', request()->sekolah_id),
                'token_dapodik' => get_setting('token_dapodik', request()->sekolah_id),
                'logo_sekolah' => get_setting('logo_sekolah', request()->sekolah_id),
                'logo_dinas' => get_setting('logo_dinas', request()->sekolah_id),
                'kop_gambar' => get_setting('kop_gambar', request()->sekolah_id),
                'bg_login' => get_setting('bg_login'),
                'ttd_kepsek' => get_setting('ttd_kepsek', request()->sekolah_id, request()->semester_id),
                'ttd_tinggi' => get_setting('ttd_tinggi', request()->sekolah_id, request()->semester_id),
                'ttd_lebar' => get_setting('ttd_lebar', request()->sekolah_id, request()->semester_id),
                'ttd_top' => get_setting('ttd_top', request()->sekolah_id, request()->semester_id),
                'ttd_left' => get_setting('ttd_left', request()->sekolah_id, request()->semester_id),
                'periode' => substr(request()->semester_id, -1),
                'sekolah' => $sekolah,
            ];
        }
        return response()->json($data);
    }
    public function sso(){
        // Rahasia tidak pernah dikirim balik; form cukup tahu apakah sudah tersimpan.
        $sso = SsoController::settings();
        $sso['has_secret'] = $sso['client_secret'] !== '';
        $sso['client_secret'] = '';
        return response()->json($sso);
    }
    public function sso_update(Request $request){
        $request->validate(
            [
                'enabled' => 'boolean',
                'issuer' => 'nullable|url',
                'client_id' => 'nullable|string',
                'client_secret' => 'nullable|string',
                'scopes' => 'nullable|string',
                'label' => 'nullable|string|max:100',
            ],
            [
                'issuer.url' => 'Issuer URL harus berupa alamat http/https yang valid.',
            ]
        );
        $sso = SsoController::settings();
        $issuer = $request->has('issuer') ? rtrim((string) $request->issuer, '/') : $sso['issuer'];
        $client_id = $request->has('client_id') ? (string) $request->client_id : $sso['client_id'];
        $client_secret = $request->filled('client_secret') ? (string) $request->client_secret : $sso['client_secret'];
        $enabled = $request->boolean('enabled');
        if ($enabled && (!$issuer || !$client_id || !$client_secret)) {
            return response()->json([
                'errors' => [
                    'issuer' => ['Issuer URL, Client ID, dan Client Secret wajib diisi sebelum SSO diaktifkan.'],
                ],
            ], 422);
        }
        $simpan = [
            'sso_enabled' => $enabled ? '1' : '0',
            'sso_issuer' => $issuer,
            'sso_client_id' => $client_id,
            'sso_scopes' => (string) ($request->scopes ?: $sso['scopes']),
            'sso_label' => (string) ($request->label ?: 'Masuk dengan SSO'),
        ];
        if ($request->filled('client_secret')) {
            $simpan['sso_client_secret'] = $request->client_secret;
        }
        foreach ($simpan as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key, 'sekolah_id' => NULL, 'semester_id' => NULL],
                ['value' => $value]
            );
        }
        return response()->json([
            'color' => 'success',
            'title' => 'Berhasil!',
            'text' => 'Pengaturan SSO berhasil disimpan',
        ]);
    }
    private function bytesToMB($bytes) {
        return number_format($bytes / (1024 * 1024), 2);
    }
    public function update(Request $request){
        $request->validate(
            [
                'jabatan' => 'required',
                'semester_id' => 'required',
                'zona' => 'required',
                'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
                'bg_login' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
                'logo_dinas' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
                'kop_gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'ttd_kepsek' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
                'ttd_tinggi' => 'nullable|numeric',
                'ttd_lebar' => 'nullable|numeric',
                'ttd_top' => 'nullable|numeric',
                'ttd_left' => 'nullable|numeric',
            ],
            [
                'semester_id.required' => 'Periode Aktif tidak boleh kosong.',
                'zona.required' => 'Zona Waktu tidak boleh kosong.',
                'jabatan.required' => 'Jabatan Kepala sekolah tidak boleh kosong.',
                'photo.image' => 'Logo sekolah harus berupa berkas gambar',
                'photo.mimes' => 'Logo sekolah harus berekstensi (jpg, jpeg, png)',
                'photo.max' => 'Logo sekolah maksimal 1 MB.',
                'bg_login.image' => 'Kustom Background harus berupa berkas gambar',
                'bg_login.mimes' => 'Kustom Background harus berekstensi (jpg, jpeg, png)',
                'bg_login.max' => 'Kustom Background maksimal 1 MB.',
                'logo_dinas.image' => 'Logo Dinas harus berupa berkas gambar',
                'logo_dinas.mimes' => 'Logo Dinas harus berekstensi (jpg, jpeg, png)',
                'logo_dinas.max' => 'Logo Dinas maksimal 1 MB.',
                'kop_gambar.image' => 'Gambar Kop harus berupa berkas gambar',
                'kop_gambar.mimes' => 'Gambar Kop harus berekstensi (jpg, jpeg, png)',
                'kop_gambar.max' => 'Gambar Kop maksimal 2 MB.',
                'ttd_kepsek.image' => 'File TTD Kepala Sekolah harus berupa berkas gambar',
                'ttd_kepsek.mimes' => 'File TTD Kepala harus berekstensi (jpg, jpeg, png)',
                'ttd_kepsek.max' => 'File TTD Kepala maksimal 1 MB.',
                'ttd_tinggi.numeric' => 'Ukuran Tinggi harus berupa angka.',
                'ttd_lebar.numeric' => 'Ukuran Lebar harus berupa angka.',
                'ttd_top.numeric' => 'Minus Margin Atas harus berupa angka.',
                'ttd_left.numeric' => 'Minus Margin Kiri harus berupa angka.',
            ]
        );
        Semester::where('periode_aktif', 1)->update(['periode_aktif' => 0]);
        $s = Semester::find($request->semester_id);
        $s->periode_aktif = 1;
        $s->save();
        if($request->tanggal_rapor){
            Setting::updateOrCreate(
                [
                    'key' => 'tanggal_rapor',
                    'sekolah_id' => $request->sekolah_id,
                    'semester_id' => $request->semester_aktif,
                ],
                [
                    'value' => $request->tanggal_rapor,
                ]
            );
        }
        if($request->tanggal_rapor_pts){
            Setting::updateOrCreate(
                [
                    'key' => 'tanggal_rapor_pts',
                    'sekolah_id' => $request->sekolah_id,
                    'semester_id' => $request->semester_aktif,
                ],
                [
                    'value' => $request->tanggal_rapor_pts,
                ]
            );
        }
        if($request->tanggal_rapor_kelas_akhir){
            Setting::updateOrCreate(
                [
                    'key' => 'tanggal_rapor_kelas_akhir',
                    'sekolah_id' => $request->sekolah_id,
                    'semester_id' => $request->semester_aktif,
                ],
                [
                    'value' => $request->tanggal_rapor_kelas_akhir,
                ]
            );
        }
        if($request->tanggal_rapor_uts){
            Setting::updateOrCreate(
                [
                    'key' => 'tanggal_rapor_uts',
                    'sekolah_id' => $request->sekolah_id,
                    'semester_id' => $request->semester_aktif,
                ],
                [
                    'value' => $request->tanggal_rapor_uts,
                ]
            );
        }
        Setting::updateOrCreate(
            [
                'key' => 'zona',
                'sekolah_id' => $request->sekolah_id,
            ],
            [
                'value' => $request->zona,
            ]
        );
        Config::set('global.'.$request->sekolah_id.'.zona', $request->zona);
        if($request->rombel_4_tahun){
            $rombongan_belajar_id = [];
            foreach(json_decode($request->rombel_4_tahun) as $rombel_4_tahun){
                $rombongan_belajar_id[] = $rombel_4_tahun;
                RombelEmpatTahun::updateOrCreate(
                    [
                        'rombongan_belajar_id' => $rombel_4_tahun,
                        'sekolah_id' => $request->sekolah_id,
                        'semester_id' => $request->semester_aktif,
                    ],
                    [
                        'last_sync' => now(),
                    ]
                );
            }
            RombelEmpatTahun::whereNotIn('rombongan_belajar_id', $rombongan_belajar_id)->where('sekolah_id', $request->sekolah_id)->where('semester_id', $request->semester_aktif)->delete();
        } else {
            RombelEmpatTahun::where('sekolah_id', $request->sekolah_id)->where('semester_id', $request->semester_aktif)->delete();
        }
        Setting::where('key', 'token_dapodik')->where('sekolah_id',  request()->sekolah_id)->delete();
        Setting::where('key', 'url_dapodik')->where('sekolah_id',  request()->sekolah_id)->delete();
        if($request->token_dapodik){
            Setting::updateOrCreate(
                [
                    'key' => 'token_dapodik',
                    'sekolah_id' => request()->sekolah_id,
                ],
                [
                    'value' => request()->token_dapodik,
                ]
            );
        }
        if($request->url_dapodik){
            Setting::updateOrCreate(
                [
                    'key' => 'url_dapodik',
                    'sekolah_id' => request()->sekolah_id,
                ],
                [
                    'value' => request()->url_dapodik,
                ]
            );
        }
        $logo_sekolah = NULL;
        if($request->bg_login){
            $bg_login = $request->bg_login->store('images', 'public');
            Setting::updateOrCreate(
                [
                    'key' => 'bg_login',
                ],
                [
                    'value' => '/storage/images/'.basename($bg_login),
                ]
            );
        }
        // Kop Transkrip Nilai (per sekolah, tanpa semester): Logo Dinas (kiri kop otomatis) & Gambar Kop jadi.
        foreach(['logo_dinas', 'kop_gambar'] as $kunci){
            if($request->hasFile($kunci)){
                $berkas = $request->file($kunci)->store('images', 'public');
                Setting::updateOrCreate(
                    [
                        'key' => $kunci,
                        'sekolah_id' => request()->sekolah_id,
                    ],
                    [
                        'value' => '/storage/images/'.basename($berkas),
                    ]
                );
            }
        }
        if($request->ttd_kepsek){
            $ttd_kepsek = $request->ttd_kepsek->store('images', 'public');
            Setting::updateOrCreate(
                [
                    'key' => 'ttd_kepsek',
                    'sekolah_id' => request()->sekolah_id,
                    'semester_id' => request()->semester_aktif,
                ],
                [
                    'value' => '/storage/images/'.basename($ttd_kepsek),
                ]
            );
        }
        if($request->ttd_tinggi){
            Setting::updateOrCreate(
                [
                    'key' => 'ttd_tinggi',
                    'sekolah_id' => $request->sekolah_id,
                    'semester_id' => request()->semester_aktif,
                ],
                [
                    'value' => $request->ttd_tinggi,
                ]
            );
        } else {
            Setting::where(function($query){
                $query->where('key', 'ttd_tinggi');
                $query->where('semester_id', request()->semester_aktif);
                $query->where('sekolah_id',  request()->sekolah_id);
            })->delete();
        }
        if($request->ttd_lebar){
            Setting::updateOrCreate(
                [
                    'key' => 'ttd_lebar',
                    'sekolah_id' => $request->sekolah_id,
                    'semester_id' => request()->semester_aktif,
                ],
                [
                    'value' => $request->ttd_lebar,
                ]
            );
        } else {
            Setting::where(function($query){
                $query->where('key', 'ttd_lebar');
                $query->where('semester_id', request()->semester_aktif);
                $query->where('sekolah_id',  request()->sekolah_id);
            })->delete();
        }
        if($request->ttd_top){
            Setting::updateOrCreate(
                [
                    'key' => 'ttd_top',
                    'sekolah_id' => $request->sekolah_id,
                    'semester_id' => request()->semester_aktif,
                ],
                [
                    'value' => $request->ttd_top,
                ]
            );
        } else {
            Setting::where(function($query){
                $query->where('key', 'ttd_top');
                $query->where('semester_id', request()->semester_aktif);
                $query->where('sekolah_id',  request()->sekolah_id);
            })->delete();
        }
        if($request->ttd_left){
            Setting::updateOrCreate(
                [
                    'key' => 'ttd_left',
                    'sekolah_id' => $request->sekolah_id,
                    'semester_id' => request()->semester_aktif,
                ],
                [
                    'value' => $request->ttd_left,
                ]
            );
        } else {
            Setting::where(function($query){
                $query->where('key', 'ttd_left');
                $query->where('semester_id', request()->semester_aktif);
                $query->where('sekolah_id',  request()->sekolah_id);
            })->delete();
        }
        if($request->photo){
            $sekolah = Sekolah::find($request->sekolah_id);
            $logo = $request->photo->store('images', 'public');
            $sekolah->logo_sekolah = basename($logo);
            $sekolah->save();
            Setting::updateOrCreate(
                [
                    'key' => 'logo_sekolah',
                    'sekolah_id' => request()->sekolah_id,
                ],
                [
                    'value' => '/storage/images/'.basename($logo),
                ]
            );
            $logo_sekolah = '/storage/images/'.basename($logo);
        }
        //$sekolah->guru_id = $request->kepala_sekolah;
        Kasek::updateOrCreate(
            [
                'sekolah_id' => $request->sekolah_id,
                'semester_id' => $request->semester_aktif,
            ],
            [
                'guru_id' => $request->kepala_sekolah,
            ]
        );
        Setting::updateOrCreate(
            [
                'key' => 'jabatan',
                'sekolah_id' => request()->sekolah_id,
                'semester_id' => request()->semester_aktif,
            ],
            [
                'value' => request()->jabatan,
            ]
        );
        $data = [
            'color' => 'success',
            'title' => 'Berhasil!',
            'text' => 'Pengaturan berhasil disimpan',
            'logo_sekolah' => $logo_sekolah,
        ];
        return response()->json($data);
    }
    public function reset_setting(){
        // sekolah_id dikirim oleh setelan per sekolah (logo dinas, gambar kop) agar sekolah lain tidak ikut terhapus.
        Setting::where('key', request()->data)
            ->when(request()->sekolah_id, fn ($query) => $query->where('sekolah_id', request()->sekolah_id))
            ->delete();
    }
    /**
     * Daftar pengguna /pengaturan/pengguna.
     * Dulu filter sekolah+peran (subquery peran ber-team) diulang 5× di pencarian dengan OR tak dikelompokkan
     * (filter Jenis Pengguna pun hanya berlaku pada cabang email), dan cocok-tidaknya password bawaan dihitung
     * dengan bcrypt DI BROWSER per baris tiap render → halaman macet saat mengetik. Kini filter dipasang sekali,
     * pencarian dikelompokkan, dan status password bawaan dihitung di server (di-cache per hash) tanpa
     * mengirim hash password ke browser.
     */
    public function users(){
        $periode = request()->periode_aktif;
        $cari = trim((string) request()->q);
        $peran = request()->role_id;
        $urut = in_array(request()->sortby, ['name', 'email', 'nuptk', 'nisn'], true) ? request()->sortby : 'name';
        $arah = strtolower((string) request()->sortbydesc) === 'desc' ? 'desc' : 'asc';
        $cacheKey = 'setting_users:v'.$this->usersCacheVersion().':'.md5(json_encode([
            request()->sekolah_id, $periode, $cari, $peran, $urut, $arah,
            request()->page, request()->per_page,
        ]));
        $payload = Cache::remember($cacheKey, now()->addSeconds(60), function() use ($periode, $cari, $peran, $urut, $arah){
            $team = Team::where('name', $periode)->first();
            $data = User::with(['roles' => function($query) use ($team){
                $query->wherePivot('team_id', $team?->id);
            }])->where('sekolah_id', request()->sekolah_id)
            ->whereHasRole(['guru', 'siswa', 'tu'], $periode)
            ->when($peran && $peran !== 'all', fn ($query) => $query->whereHasRole($peran, $periode))
            ->when($cari !== '', function($query) use ($cari){
                $pola = '%' . $cari . '%';
                $query->where(fn ($q) => $q->where('name', 'ILIKE', $pola)->orWhere('nuptk', 'ILIKE', $pola)
                    ->orWhere('nisn', 'ILIKE', $pola)->orWhere('email', 'ILIKE', $pola));
            })->orderBy($urut, $arah)->paginate(request()->per_page);
            $koleksi = $data->getCollection();
            $jenisGuru = Ptk::whereIn('guru_id', $koleksi->pluck('guru_id')->filter())
                ->pluck('jenis_kelamin', 'guru_id');
            $jenisPd = PesertaDidik::whereIn('peserta_didik_id', $koleksi->pluck('peserta_didik_id')->filter())
                ->pluck('jenis_kelamin', 'peserta_didik_id');
            $koleksi->each(function ($user) use ($jenisGuru, $jenisPd) {
                $user->jenis_kelamin = $jenisGuru[$user->guru_id] ?? $jenisPd[$user->peserta_didik_id] ?? NULL;
                $user->password_bawaan = $this->passwordBawaan($user->password, $user->default_password);
                $user->makeHidden('password');
            });
            $roles = Role::whereNotIn('id', [1,2,6])->get();
            return ['status' => 'success', 'data' => $data->toArray(), 'roles' => $roles->toArray()];
        });
        return response()->json($payload);
    }
    private function usersCacheVersion(){
        return (int) Cache::get('setting_users_version', 0);
    }
    private function flushUsersCache(){
        Cache::forever('setting_users_version', $this->usersCacheVersion() + 1);
    }
    /** Lihat App\Services\PasswordBawaan (dipakai juga /referensi/peserta-didik). */
    private function passwordBawaan(?string $hash, ?string $bawaan): bool {
        return PasswordBawaan::cek($hash, $bawaan);
    }
    /**
     * Admin masuk sebagai guru (dari /pengaturan/pengguna) tanpa tahu password guru.
     * Hanya admin periode aktif, hanya akun guru (guru_id terisi) di sekolah yang sama.
     * Mengembalikan payload sama persis dengan login biasa (token Sanctum baru milik guru);
     * frontend menyimpan sesi admin di localStorage "adminAsal" agar bisa "Kembali ke Admin".
     */
    public function login_sebagai(){
        $semester = Semester::find(request()->semester_id);
        $admin = request()->user();
        if(!$semester || !$admin->hasRole('admin', $semester->nama)){
            return response()->json([
                'color' => 'error',
                'title' => 'Gagal!',
                'text' => 'Hanya Administrator yang boleh masuk sebagai pengguna lain.',
            ], 403);
        }
        // Guru atau siswa di sekolah admin. Peran diperiksa di semester aktif, bukan hanya kolom relasi,
        // supaya akun tanpa peran aktif tidak bisa dipakai masuk.
        $target = User::where('user_id', request()->user_id)
            ->where('sekolah_id', $admin->sekolah_id)
            ->where(function($query){
                $query->whereNotNull('guru_id');
                $query->orWhereNotNull('peserta_didik_id');
            })
            ->whereHasRole(['guru', 'siswa'], $semester->nama)
            ->first();
        if(!$target){
            return response()->json([
                'color' => 'error',
                'title' => 'Gagal!',
                'text' => 'Pengguna bukan guru atau siswa aktif di sekolah ini.',
            ], 422);
        }
        Log::info('Admin masuk sebagai pengguna', [
            'admin' => $admin->email,
            'pengguna' => $target->email,
            'jenis' => $target->peserta_didik_id ? 'siswa' : 'guru',
            'ip' => request()->ip(),
        ]);
        return response()->json(app(AuthController::class)->loggedUser($target));
    }
    /**
     * Satu password default untuk SEMUA akun PTK (guru/TU periode aktif, guru_id terisi) di sekolah admin.
     * password, password_dapo & default_password diisi sama → kolom Password di /pengaturan/pengguna menampilkannya.
     * Akun admin yang sedang memakai halaman ini tidak ikut diubah. Hash dibuat sekali lalu satu UPDATE.
     */
    public function password_ptk(){
        $semester = Semester::find(request()->semester_id);
        $admin = request()->user();
        if(!$semester || !$admin->hasRole('admin', $semester->nama)){
            return response()->json([
                'color' => 'error',
                'title' => 'Gagal!',
                'text' => 'Hanya Administrator yang boleh mengubah password PTK.',
            ], 403);
        }
        $validasi = validator(request()->all(), [
            'password' => ['required', 'string', 'min:6', 'max:50', 'regex:/^\S+$/'],
        ], [
            'password.required' => 'Password default wajib diisi.',
            'password.min' => 'Password default minimal 6 karakter.',
            'password.max' => 'Password default maksimal 50 karakter.',
            'password.regex' => 'Password default tidak boleh mengandung spasi.',
        ]);
        if($validasi->fails()){
            return response()->json([
                'color' => 'error',
                'title' => 'Gagal!',
                'text' => $validasi->errors()->first(),
            ], 422);
        }
        $password = request()->password;
        $jumlah = User::where('sekolah_id', $admin->sekolah_id)
            ->whereNotNull('guru_id')
            ->where('user_id', '<>', $admin->user_id)
            ->whereHasRole(['guru', 'tu'], $semester->nama)
            ->update([
                'password' => bcrypt($password),
                'password_dapo' => md5($password),
                'default_password' => $password,
            ]);
        Log::info('Password default PTK diterapkan', [
            'admin' => $admin->email,
            'jumlah' => $jumlah,
            'ip' => request()->ip(),
        ]);
        if ($jumlah) {
            $this->flushUsersCache();
        }
        return response()->json([
            'color' => $jumlah ? 'success' : 'warning',
            'title' => $jumlah ? 'Berhasil!' : 'Tidak ada perubahan',
            'text' => $jumlah
                ? "Password default diterapkan ke {$jumlah} akun PTK."
                : 'Tidak ada akun PTK di periode ini.',
        ]);
    }
    public function detil_user(){
        $team = Team::where('name', request()->periode_aktif)->first();
        $user = User::with(['roles'])->find(request()->user_id);
        $user_roles = $user->rolesTeams;
        $roles = [];
        if($user->guru_id){
            $roles = Role::select('id as value', 'display_name as text')->whereIn('name', ['waka', 'kaprog', 'internal'])->orderBy('id')->get();
        }
        $user->password_bawaan = $this->passwordBawaan($user->password, $user->default_password);
        $user->makeHidden('password');
        $collection = collect($user_roles);
        $sorted = $collection->sortBy('name', SORT_NATURAL);
        $data = [
            'user' => $user,
            'roles' => $roles,
            'permission' => $sorted->values()->all(),
        ];
        return response()->json($data);
    }
    public function update_user(){
        $user = User::find(request()->user_id);
        $update = NULL;
        $text_success = 'Unknow';
        $text_failed = 'Unknow';
        if(request()->aksi == 'hapus-akses'){
            $text_success = 'Hak Akses berhasil dihapus';
            $text_failed = 'Hak Akses Pengguna gagal dihapus.';
            $update = $user->removeRole(request()->role, request()->periode_aktif);
        }
        if(request()->aksi == 'reset-password'){
            $text_success = 'Password pengguna berhasil direset';
            $text_failed = 'Password pengguna gagal direset.';
            if(!$user->default_password){
                $user->default_password = strtolower(Str::random(8));
            }
            $user->password = bcrypt($user->default_password);
            $update = $user->save();
        }
        if($update){
            $data = [
                'color' => 'success',
                'title' => 'Berhasil!',
                'text' => $text_success,
            ];
        } else {
            $data = [
                'color' => 'error',
                'title' => 'Gagal!',
                'text' => $text_failed.' Silahkan coba beberapa saat lagi!',
            ];
        }
        if ($update) {
            $this->flushUsersCache();
        }
        return response()->json($data);
    }
    public function update_akses(){
        $user = User::find(request()->user_id);
        foreach(request()->akses as $akses){
            if(!$user->hasRole($akses, request()->periode_aktif)){
                $user->addRole($akses, request()->periode_aktif);
            }
        }
        $this->flushUsersCache();
        $data = [
            'color' => 'success',
            'title' => 'Berhasil!',
            'text' => 'Data Pengguna berhasil diperbaharui',
        ];
        return response()->json($data);
    }
    public function generate_pengguna(){
        $aksi = request()->input('aksi');
        if(!in_array($aksi, ['pd', 'ptk'], true)){
            return response()->json([
                'color' => 'error',
                'title' => 'Gagal!',
                'text' => 'Aksi generate tidak dikenal.',
            ], 422);
        }
        $admin = request()->user();
        $semester = Semester::find(request()->semester_id);
        if(!$admin || !$semester || $semester->nama !== request()->periode_aktif || (string) $admin->sekolah_id !== (string) request()->sekolah_id){
            return response()->json([
                'color' => 'error',
                'title' => 'Gagal!',
                'text' => 'Anda tidak memiliki akses untuk melakukan aksi ini.',
            ], 403);
        }
        $function = 'generate_'.$aksi;
        $data = $this->{$function}();
        $this->flushUsersCache();
        return response()->json($data);
    }
    private function generate_ptk(){
        $insert = 0;
        $jenis = request()->jenis_gtk;
        $data = Ptk::where(function($query) use ($jenis){
            $query->whereDoesntHave('ptk_keluar', function($query){
                $query->where('semester_id', request()->semester_id);
            });
            $query->where('sekolah_id', request()->sekolah_id);
            $query->whereNotNull('email');
            if(in_array($jenis, ['guru', 'tendik'])){
                $query->whereIn('jenis_ptk_id', jenis_gtk($jenis)->all());
            }
        })->with(['bimbing_pd' => function($query){
            $query->whereHas('akt_pd', function($query){
                $query->whereHas('anggota_akt_pd', function($query){
                    $query->whereHas('siswa', function($query){
                        $query->whereHas('anggota_rombel', function($query){
                            $query->where('semester_id', request()->semester_id);
                        });
                    });
                });
            });
        }])->get();
        $jenis_tu = jenis_gtk('tendik');
		$asesor = jenis_gtk('asesor');
        $PembinaRole = Role::where('name', 'pembina_ekskul')->first();
        $p5Role = Role::where('name', 'guru-p5')->first();
        $WalasRole = Role::where('name', 'wali')->first();
        $PilihanRole = Role::where('name', 'pilihan')->first();
        $adminRole = Role::where('name', 'admin')->first();
        $pembimbingRole = Role::where('name', 'pembimbing')->first();
        $all_role = ['pembina_ekskul', 'guru-p5', 'wali', 'admin', 'pembimbing'];
        if($data){
            foreach($data as $d){
                $insert++;
                $new_password = strtolower(Str::random(8));
                $user = User::where('guru_id', $d->guru_id)->first();
                if($user){
                    $user->name = $d->nama_lengkap;
                    if($this->needsGeneratedEmail($user)){
                        $user->email = $this->check_email($d, 'guru_id');
                    }
                    $user->save();
                } else {
                    $user_email = $this->check_email($d, 'guru_id');
                    $user = User::create([
                        'name' => $d->nama_lengkap,
						'email' => $user_email,
						'nuptk'	=> $d->nuptk,
						'password' => bcrypt($new_password),
						'last_sync'	=> now(),
						'sekolah_id'	=> request()->sekolah_id,
						'password_dapo'	=> md5($new_password),
						'guru_id'	=> $d->guru_id,
						'default_password' => $new_password,
                    ]);
                }
                $user->removeRoles($all_role, request()->periode_aktif);
                if($jenis_tu->contains($d->jenis_ptk_id)){
                    $role = Role::where('name', 'tu')->first();
                } elseif($asesor->contains($d->jenis_ptk_id)){
                    $role = Role::where('name', 'user')->first();
                } else {
                    $role = Role::where('name', 'guru')->first();
                }
                if($role && !$user->hasRole($role, request()->periode_aktif)){
                    $user->addRole($role, request()->periode_aktif);
                }
                $find_rombel = RombonganBelajar::where('guru_id', $d->guru_id)->where('semester_id', request()->semester_id)->where('jenis_rombel', 1)->first();
				if($find_rombel){
                    if(!$user->hasRole($WalasRole, request()->periode_aktif)){
                        $user->addRole($WalasRole, request()->periode_aktif);
                    }
                } else {
                    $user->removeRole($WalasRole, request()->periode_aktif);
                }
                $find_pilihan = RombonganBelajar::where('guru_id', $d->guru_id)->where('semester_id', request()->semester_id)->where('jenis_rombel', 16)->first();
				if($find_pilihan){
                    if(!$user->hasRole($PilihanRole, request()->periode_aktif)){
                        $user->addRole($PilihanRole, request()->periode_aktif);
                    }
                } else {
                    $user->removeRole($PilihanRole, request()->periode_aktif);
                }
                $find_mapel_p5 = Pembelajaran::where('guru_id', $d->guru_id)->where('semester_id', request()->semester_id)->where('mata_pelajaran_id', 200040000)->has('tema')->first();
                if($find_mapel_p5){
                    if(!$user->hasRole($p5Role, request()->periode_aktif)){
                        if(request()->semester_id <= 20251){
                            $user->addRole($p5Role, request()->periode_aktif);
                        }
                    } elseif(request()->semester_id >= 20251){
                        $user->removeRole($p5Role, request()->periode_aktif);
                    }
                } else {
                    $user->removeRole($p5Role, request()->periode_aktif);
                }
                $find_mapel_pkl = Pembelajaran::where('guru_id', $d->guru_id)->where('semester_id', request()->semester_id)->where('mata_pelajaran_id', 800001000)->first();
                if($find_mapel_pkl){
                    if(!$user->hasRole($pembimbingRole, request()->periode_aktif)){
                        $user->addRole($pembimbingRole, request()->periode_aktif);
                    }
                } else {
                    $user->removeRole($pembimbingRole, request()->periode_aktif);
                }
                $find_ekskul = Ekstrakurikuler::where('guru_id', $d->guru_id)->where('semester_id', request()->semester_id)->first();
                if($find_ekskul){
                    if(!$user->hasRole($PembinaRole, request()->periode_aktif)){
                        $user->addRole($PembinaRole, request()->periode_aktif);
                    }
                } else {
                    $user->removeRole($PembinaRole, request()->periode_aktif);
                }
            }
        }
        if($insert){
            $data = [
                'color' => 'success',
                'title' => 'Berhasil!',
                'text' => 'Pengguna '.($jenis === 'tendik' ? 'Tendik' : ($jenis === 'guru' ? 'Guru' : 'PTK')).' berhasil diperbaharui',
            ];
        } else {
            $data = [
                'color' => 'error',
                'title' => 'Gagal!',
                'text' => 'Pengguna '.($jenis === 'tendik' ? 'Tendik' : ($jenis === 'guru' ? 'Guru' : 'PTK')).' gagal diperbaharui. Silahkan coba beberapa saat lagi!',
            ];
        }
        return $data;
    }
    private function generate_pd(){
        $insert = 0;
        $role = Role::where('name', 'siswa')->first();
        $adminRole = Role::where('name', 'admin')->first();
        $query = PesertaDidik::where(function($query){
            $query->whereDoesntHave('pd_keluar', function($query){
                $query->where('semester_id', request()->semester_id);
            });
            $query->where('sekolah_id', request()->sekolah_id);
        })->orderBy('peserta_didik_id');
        $total = (clone $query)->count();
        $chunked = request()->has('offset') || request()->has('limit');
        if($chunked){
            $limit = min(100, max(10, (int) request()->input('limit', 50)));
            $offset = max(0, (int) request()->input('offset', 0));
        } else {
            $limit = $total;
            $offset = 0;
        }
        $rows = $query->skip($offset)->take($limit)->get();
        foreach($rows as $d){
            $insert++;
            $user_email = $d->nisn
                ? strtolower(trim((string) $d->nisn)).'@yepelepe.web.id'
                : $this->check_email($d, 'peserta_didik_id');
            $new_password = $d->tanggal_lahir
                ? \Carbon\Carbon::parse($d->tanggal_lahir)->format('dmY')
                : strtolower(Str::random(8));
            $user = User::where('peserta_didik_id', $d->peserta_didik_id)->first();
            if(!$user){
                $user = User::create([
                    'name' => $d->nama,
                    'email' => $user_email,
                    'nisn' => $d->nisn,
                    'password' => bcrypt($new_password),
                    'last_sync' => now(),
                    'sekolah_id' => request()->sekolah_id,
                    'password_dapo' => md5($new_password),
                    'peserta_didik_id' => $d->peserta_didik_id,
                    'default_password' => $new_password,
                ]);
            } elseif(!$user->email){
                $user->email = $user_email;
                $user->save();
            }
            if(!$d->email){
                $d->email = $user->email;
                $d->save();
            }
            $user->removeRole($adminRole, request()->periode_aktif);
            if(!$user->hasRole($role, request()->periode_aktif)){
                $user->addRole($role, request()->periode_aktif);
            }
        }
        $processed = $offset + $rows->count();
        $done = !$chunked || $processed >= $total || $rows->isEmpty();
        $result = [
            'done' => $done,
            'processed' => $processed,
            'total' => $total,
        ];
        if(!$done){
            return array_merge($result, [
                'color' => 'info',
                'title' => 'Memproses...',
                'text' => $processed.' dari '.$total.' akun PD diproses',
            ]);
        }
        if($insert){
            return array_merge($result, [
                'color' => 'success',
                'title' => 'Berhasil!',
                'text' => 'Pengguna Peserta Didik berhasil diperbaharui',
            ]);
        }
        return array_merge($result, [
            'color' => 'error',
            'title' => 'Gagal!',
            'text' => 'Pengguna Peserta Didik gagal diperbaharui. Silahkan coba beberapa saat lagi!',
        ]);
    }
    public function tautkan_sso(){
        $user = User::find(request()->user_id);
        $email = strtolower(trim((string) request()->email));
        if(!$user || !filter_var($email, FILTER_VALIDATE_EMAIL)){
            return response()->json([
                'color' => 'error',
                'title' => 'Gagal!',
                'text' => 'Email SSO tidak valid.',
            ]);
        }
        if(User::where(function ($query) use ($email){
            $query->whereRaw('lower(email) = ?', [$email])->orWhereRaw('lower(sso_email) = ?', [$email]);
        })->where('user_id', '<>', $user->user_id)->exists()){
            return response()->json([
                'color' => 'error',
                'title' => 'Gagal!',
                'text' => 'Email SSO sudah digunakan pengguna lain.',
            ]);
        }
        $user->sso_email = $email;
        $user->save();
        $this->flushUsersCache();
        return response()->json([
            'color' => 'success',
            'title' => 'Berhasil!',
            'text' => 'Akun berhasil ditautkan dengan SSO.',
            'sso_email' => $email,
        ]);
    }
    public function putuskan_sso(){
        $user = User::find(request()->user_id);
        if(!$user){
            return response()->json([
                'color' => 'error',
                'title' => 'Gagal!',
                'text' => 'Pengguna tidak ditemukan.',
            ]);
        }
        $user->sso_email = null;
        $user->save();
        $this->flushUsersCache();
        return response()->json([
            'color' => 'success',
            'title' => 'Berhasil!',
            'text' => 'Akun berhasil diputus dari SSO.',
            'email' => $user->email,
            'sso_email' => null,
        ]);
    }
    private function needsGeneratedEmail($user){
        return !$user->email || !str_ends_with(strtolower($user->email), '@yepelepe.web.id');
    }
    private function buat_email($nama, $kecualiUserId = null){
        $base = Str::slug(explode(' ', trim((string) $nama))[0] ?: 'user');
        $email = $base.'@yepelepe.web.id';
        $i = 2;
        while(User::where(function ($query) use ($email){
            $query->where('email', $email)->orWhere('sso_email', $email);
        })->when($kecualiUserId, fn ($query) => $query->where('user_id', '<>', $kecualiUserId))->exists()){
            $email = $base.$i.'@yepelepe.web.id';
            $i++;
        }
        return $email;
    }
    private function check_email($user, $field){
        return $this->buat_email($user->nama ?? $user->name ?? '');
    }
    public function unduhan(){
        $data = [
            'data' => view('unduhan')->render(),
        ];
        return response()->json($data);
    }
    private function getLastPulldate(){
        $gitPath = base_path('.git/FETCH_HEAD');
        $lastPullDate = NULL;
        if (file_exists($gitPath)) {
            $lastPullTimestamp = filemtime($gitPath);
            $lastPullDate = date("d/m/Y H:i:s", $lastPullTimestamp);
        }
        return $lastPullDate;
    }
    public function changelog(){
        $data = [
            'data' => view('changelog')->render(),
            'lastPullDate' => $this->getLastPulldate(),
        ];
        return response()->json($data);
    }
    public function github(Request $request){
        $request->validate([
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|between:1,100',
        ]);
        $page = $request->integer('page', 1);
        $perPage = $request->integer('per_page', 10);
        $repo = 'devsmkyplppbg/eraporsmk';

        try {
            $feed = Cache::remember("changelog:{$repo}:main:{$page}:{$perPage}", 300, function () use ($repo, $page, $perPage) {
                $response = Http::acceptJson()->connectTimeout(3)->timeout(8)
                    ->get("https://api.github.com/repos/{$repo}/commits", [
                        'sha' => 'main', 'page' => $page, 'per_page' => $perPage,
                    ])->throw();
                $rows = $response->json();
                if (!is_array($rows) || !array_is_list($rows)) {
                    throw new \UnexpectedValueException('Invalid GitHub commit list');
                }
                return [
                    'data' => array_map(static fn ($row) => [
                        'sha' => $row['sha'],
                        'message' => $row['commit']['message'],
                        'date' => $row['commit']['author']['date'],
                        'author' => $row['commit']['author']['name'],
                    ], $rows),
                    'has_next' => str_contains($response->header('Link'), 'rel="next"'),
                ];
            });
        } catch (\Illuminate\Http\Client\HttpClientException|\UnexpectedValueException $e) {
            return response()->json(['message' => 'Riwayat commit GitHub belum dapat dimuat.'], 503);
        }
        return response()->json($feed + ['lastPullDate' => $this->getLastPulldate()]);
    }
    public function check_update(){
        $local = getLastCommit();
        $github = getCurrentHead();
        $data = [
            'win' => Str::contains(php_uname('s'), 'Windows'),
            'tersedia' => cekUpdate(),
            'local' => $local,
            'github' => $github,
            'cekDiff' => cekDiff($local, $github),
        ];
        return response()->json($data);
    }
    /**
     * Backup database. Dua jalur, otomatis:
     * 1. pg_dump (spatie/laravel-backup) bila PHP boleh menjalankan program (proc_open) dan pg_dump berhasil —
     *    umumnya Windows/instalasi bawaan.
     * 2. Selain itu (mis. Linux aaPanel yang mematikan proc_open, atau pg_dump tak ditemukan) → App\Services\DumpPostgres:
     *    dump SQL lengkap murni PHP, ZIP berformat sama sehingga tampil di daftar backup yang sama.
     */
    public function proses_backup(){
        Storage::deleteDirectory('app/backup-temp');
        $catatan = [];
        if(function_exists('proc_open')){
            try {
                $exitCode = Artisan::call('backup:run --only-db --disable-notifications');
                $output = Artisan::output();
                $final = array_filter(collect(Str::of($output)->explode("\r\n")->all())->reject(function ($value) {
                    return Str::contains($value, '#');
                })->unique()->all());
                if ($exitCode === 0) {
                    return response()->json([
                        'message' => 'Backup berhasil dijalankan',
                        'output' => $final,
                        'exitCode' => $exitCode,
                    ]);
                }
                $catatan[] = 'pg_dump gagal, dialihkan ke backup PHP.';
            } catch (\Throwable $e) {
                $catatan[] = 'pg_dump tidak bisa dijalankan, dialihkan ke backup PHP.';
            }
        }
        try {
            $hasil = app(DumpPostgres::class)->backupZip(storage_path('app/private/'.$this->folder));
            return response()->json([
                'message' => 'Backup berhasil dijalankan',
                'output' => array_merge($catatan, [
                    'Database: '.$hasil['tabel'].' tabel, '.$hasil['view'].' view, '.number_format($hasil['baris'], 0, ',', '.').' baris data.',
                    'Berkas: '.basename($hasil['zip']).' ('.number_format($hasil['ukuran'] / 1048576, 1, ',', '.').' MB).',
                ]),
                'exitCode' => 0,
            ]);
        } catch (\Throwable $e) {
            Log::error('Backup database (PHP) gagal', ['error' => $e->getMessage()]);
            return response()->json([
                'message' => 'Backup gagal dijalankan',
                'output' => array_merge($catatan, [$e->getMessage()]),
                'exitCode' => 1,
            ]);
        }
    }
    public function upload_restore(){
        request()->validate(
            [
                'zip_file' => 'required|mimes:zip',
            ],
            [
                'zip_file.required' => 'Berkas Database tidak boleh kosong.',
                'zip_file.mimes' => 'Berkas Database harus berekstensi .ZIP',
            ]
        );
        $file = request()->zip_file->store($this->folder, 'local');
    }
    public function proses_restore($file){
        $options = [
            '--backup' => $file,
            '--quiet' => true,
        ];
        Artisan::call('backup:restore', $options);
    }
    public function hapus_file(){
        if(Storage::disk('local')->delete(request()->zip_file)){
            $data = [
                'color' => 'success',
                'title' => 'Berhasil!',
                'text' => 'Berkas backup berhasil dihapus',
            ];
        } else {
            $data = [
                'color' => 'error',
                'title' => 'Gagal!',
                'text' => 'Berkas backup gagal dihapus. Silahkan coba beberapa saat lagi!',
            ];
        }
        return response()->json($data);
    }
    public function status_penilaian(){
        $status_penilaian = StatusPenilaian::where('sekolah_id', request()->sekolah_id)->where('semester_id', request()->semester_id)->first();
        $data = ($status_penilaian && $status_penilaian->status) ? TRUE: FALSE;
        return response()->json($data);
    }
}
