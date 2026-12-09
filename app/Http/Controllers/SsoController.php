<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Semester;
use App\Models\User;

class SsoController extends Controller
{
    public function redirect(Request $request)
    {
        $semesterId = $request->query('semester_id')
            ?: Semester::where('periode_aktif', 1)->value('semester_id');
        $state = Str::random(48);
        $request->session()->put('sso_state', $state);
        $request->session()->put('sso_semester', $semesterId);
        $query = http_build_query([
            'response_type' => 'code',
            'client_id' => config('sso.client_id'),
            'redirect_uri' => config('sso.redirect_uri'),
            'scope' => 'openid profile email',
            'state' => $state,
        ]);
        return redirect()->away(rtrim(config('sso.url'), '/').'/api/oauth/authorize?'.$query);
    }

    public function callback(Request $request)
    {
        $state = (string) $request->session()->pull('sso_state', '');
        $semesterId = (string) $request->session()->pull('sso_semester', '');
        if ($state === '' || !hash_equals($state, (string) $request->query('state')) || $request->query('error')) {
            return redirect('/login?sso_error=state');
        }
        try {
            $token = Http::asForm()->post(rtrim(config('sso.url'), '/').'/api/oauth/token', [
                'grant_type' => 'authorization_code',
                'code' => (string) $request->query('code'),
                'redirect_uri' => config('sso.redirect_uri'),
                'client_id' => config('sso.client_id'),
                'client_secret' => config('sso.client_secret'),
            ]);
            if (!$token->successful() || !$token->json('access_token')) {
                Log::warning('SSO token exchange failed', ['status' => $token->status(), 'body' => Str::limit($token->body(), 500)]);
                return redirect('/login?sso_error=token');
            }
            $info = Http::withToken($token->json('access_token'))->acceptJson()
                ->get(rtrim(config('sso.url'), '/').'/api/oauth/userinfo');
            if (!$info->successful()) {
                Log::warning('SSO userinfo failed', ['status' => $info->status(), 'body' => Str::limit($info->body(), 500)]);
                return redirect('/login?sso_error=userinfo');
            }
            $user = $this->findUser($info->json());
            if (!$user) {
                return redirect('/login?sso_error=user');
            }
            if ($semesterId === '') {
                $semesterId = (string) Semester::where('periode_aktif', 1)->value('semester_id');
            }
            request()->merge(['semester_id' => $semesterId]);
            $payload = app(AuthController::class)->loggedUser($user);
            $key = Str::random(48);
            Cache::put('sso:login:'.$key, $payload, now()->addMinutes(2));
            return redirect('/login?sso='.$key);
        } catch (\Throwable $e) {
            Log::error('SSO login error', ['message' => $e->getMessage()]);
            return redirect('/login?sso_error=exception');
        }
    }

    public function consume(string $key)
    {
        $payload = Cache::pull('sso:login:'.$key);
        if (!$payload) {
            return response()->json(['message' => 'Sesi SSO kedaluwarsa, silakan ulangi login.'], 410);
        }
        return response()->json($payload);
    }

    private function findUser(array $sso): ?User
    {
        $email = strtolower(trim((string) ($sso['email'] ?? '')));
        if ($email !== '') {
            $user = User::whereRaw('lower(email) = ?', [$email])->first();
            if ($user) {
                return $user;
            }
        }
        $name = $this->normalize((string) ($sso['name'] ?? ''));
        if ($name === '') {
            return null;
        }
        $matches = User::all()->filter(fn ($u) => $this->normalize((string) $u->name) === $name);
        return $matches->count() === 1 ? $matches->first() : null;
    }

    private function normalize(string $name): string
    {
        $name = explode(',', $name)[0];
        $name = preg_replace('/[^A-Za-z0-9]+/', ' ', $name);
        return trim(preg_replace('/\s+/', ' ', strtoupper($name)));
    }
}
