<?php

namespace App\Http\Controllers;

use App\Models\Semester;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SsoController extends Controller
{
    /**
     * Pengaturan SSO: nilai di tabel settings menimpa nilai .env, sehingga admin
     * bisa memakai penyedia OIDC lain tanpa mengubah berkas konfigurasi server.
     */
    public static function settings(): array
    {
        $env = config('services.sso');
        $baca = function (string $key, $default = null) {
            $nilai = get_setting($key);

            return ($nilai !== null && $nilai !== '') ? $nilai : $default;
        };

        return [
            'enabled' => filter_var($baca('sso_enabled', false), FILTER_VALIDATE_BOOLEAN),
            'issuer' => rtrim((string) $baca('sso_issuer', $env['issuer']), '/'),
            'client_id' => (string) $baca('sso_client_id', $env['client_id']),
            'client_secret' => (string) $baca('sso_client_secret', $env['client_secret']),
            'scopes' => (string) $baca('sso_scopes', $env['scopes']),
            'label' => (string) $baca('sso_label', 'Masuk dengan SSO'),
            'redirect_uri' => (string) ($env['redirect'] ?: url('/sso/callback')),
        ];
    }

    /**
     * Bagian pengaturan yang boleh diketahui halaman login publik.
     */
    public static function publicConfig(): array
    {
        $sso = self::settings();

        return [
            'enabled' => $sso['enabled'] && $sso['issuer'] && $sso['client_id'] && $sso['client_secret'],
            'label' => $sso['label'],
        ];
    }

    public function redirect(Request $request)
    {
        $sso = self::settings();

        if (!self::publicConfig()['enabled'])
            return $this->gagal('sso_disabled');

        $discovery = $this->discovery($sso);

        if (!$discovery || empty($discovery['authorization_endpoint']))
            return $this->gagal('sso_config');

        $tujuan = $this->tujuan($request->query('to'));
        $state = Str::random(48);
        $verifier = Str::random(64);

        Cache::put('sso:state:'.$state, [
            'verifier' => $verifier,
            'to' => $tujuan,
        ], now()->addMinutes(10));

        $parameter = [
            'response_type' => 'code',
            'client_id' => $sso['client_id'],
            'redirect_uri' => $sso['redirect_uri'],
            'scope' => $sso['scopes'],
            'state' => $state,
            'code_challenge' => rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '='),
            'code_challenge_method' => 'S256',
        ];

        $endpoint = $discovery['authorization_endpoint'];
        $pemisah = str_contains($endpoint, '?') ? '&' : '?';

        return redirect()->away($endpoint.$pemisah.http_build_query($parameter));
    }

    public function callback(Request $request)
    {
        $sso = self::settings();

        if (!$sso['enabled'])
            return $this->gagal('sso_disabled');

        if ($request->filled('error'))
            return $this->gagal('sso_batal', (string) $request->query('error_description'));

        $state = (string) $request->query('state');
        $simpan = $state !== '' ? Cache::pull('sso:state:'.$state) : null;

        if (!$simpan)
            return $this->gagal('sso_state');

        $kode = (string) $request->query('code');

        if ($kode === '')
            return $this->gagal('sso_token');

        $discovery = $this->discovery($sso);

        if (!$discovery || empty($discovery['token_endpoint']))
            return $this->gagal('sso_config');

        try {
            $token = Http::asForm()->acceptJson()->timeout(15)->post($discovery['token_endpoint'], [
                'grant_type' => 'authorization_code',
                'code' => $kode,
                'redirect_uri' => $sso['redirect_uri'],
                'client_id' => $sso['client_id'],
                'client_secret' => $sso['client_secret'],
                'code_verifier' => $simpan['verifier'],
            ]);
        } catch (\Throwable $e) {
            Log::error('SSO token: '.$e->getMessage());

            return $this->gagal('sso_token');
        }

        if (!$token->successful() || !$token->json('access_token')) {
            Log::warning('SSO token ditolak', [
                'status' => $token->status(),
                'body' => Str::limit($token->body(), 500),
            ]);

            return $this->gagal('sso_token');
        }

        $info = null;

        if (!empty($discovery['userinfo_endpoint'])) {
            try {
                $response = Http::withToken($token->json('access_token'))
                    ->acceptJson()
                    ->timeout(15)
                    ->get($discovery['userinfo_endpoint']);

                if ($response->successful())
                    $info = $response->json();
            } catch (\Throwable $e) {
                Log::error('SSO userinfo: '.$e->getMessage());
            }
        }

        $email = strtolower(trim((string) ($info['email'] ?? '')));

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))
            return $this->gagal('sso_email');

        $user = User::whereRaw('LOWER(sso_email) = ?', [$email])->first()
            ?: User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (!$user || (isset($user->active) && !$user->active))
            return $this->gagal('sso_user');

        /* Foto di SSO adalah sumber kebenaran: URL absolutnya disimpan apa
           adanya ke profile_photo_path (kolom ini juga dipakai cookie
           `profilePhotoPath` di frontend). Balasan tanpa foto tidak
           menghapus foto yang sudah ada. */
        $foto = trim((string) ($info['picture'] ?? $info['avatar'] ?? ''));

        if ($foto !== '' && !str_starts_with($foto, 'http')) {
            $foto = rtrim($sso['issuer'], '/').'/'.ltrim($foto, '/');
        }

        $berubah = false;

        if (empty($user->sso_email)) {
            $user->sso_email = $email;
            $berubah = true;
        }

        if ($foto !== '' && $user->getRawOriginal('profile_photo_path') !== $foto) {
            $user->profile_photo_path = $foto;
            $berubah = true;
        }

        if ($berubah) {
            $user->save();
        }
        $semester = Semester::where('periode_aktif', 1)->first()
            ?: Semester::orderByDesc('semester_id')->first();

        if (!$semester)
            return $this->gagal('sso_user');

        request()->merge(['semester_id' => $semester->semester_id]);

        try {
            $muatan = app(AuthController::class)->loggedUser($user);
        } catch (\Throwable $e) {
            Log::error('SSO login: '.$e->getMessage());

            return $this->gagal('sso_token');
        }

        $kodeLogin = Str::random(64);
        Cache::put('sso:login:'.$kodeLogin, $muatan, now()->addMinutes(2));

        return $this->ke('/sso-callback?code='.$kodeLogin.'&to='.urlencode($simpan['to'] ?: '/'));
    }

    public function exchange(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string'],
        ]);

        $muatan = Cache::pull('sso:login:'.$request->input('code'));

        if (!$muatan) {
            return response()->json([
                'message' => 'Kode login SSO tidak valid atau sudah kedaluwarsa. Silakan ulangi login.',
            ], 422);
        }

        return response()->json($muatan);
    }

    private function discovery(array $sso)
    {
        if (!$sso['issuer'])
            return null;

        return Cache::remember('sso:discovery:'.sha1($sso['issuer']), now()->addHour(), function () use ($sso) {
            try {
                $response = Http::acceptJson()->timeout(10)->get($sso['issuer'].'/.well-known/openid-configuration');

                return $response->successful() ? $response->json() : null;
            } catch (\Throwable $e) {
                Log::error('SSO discovery: '.$e->getMessage());

                return null;
            }
        });
    }

    private function gagal(string $kode, ?string $pesan = null)
    {
        $query = ['sso_error' => $kode];

        if ($pesan)
            $query['sso_message'] = Str::limit($pesan, 120);

        return $this->ke('/login?'.http_build_query($query));
    }

    /**
     * Location relatif: aplikasi berjalan di balik proxy TLS, sehingga url()
     * bisa menghasilkan skema http. Browser tetap memakai asal permintaan.
     */
    private function ke(string $path)
    {
        return response('', 302, ['Location' => $path]);
    }

    /**
     * Hanya izinkan tujuan internal agar parameter `to` tidak bisa dipakai
     * mengarahkan pengguna ke situs lain setelah login.
     */
    private function tujuan($to): string
    {
        $to = is_string($to) ? trim($to) : '/';

        if ($to === '' || $to[0] !== '/' || str_starts_with($to, '//'))
            return '/';

        return $to;
    }
}
