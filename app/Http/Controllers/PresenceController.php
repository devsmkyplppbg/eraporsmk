<?php

namespace App\Http\Controllers;

use App\Models\Semester;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PresenceController extends Controller
{
    // Satu heartbeat tiap 30 detik; toleransi dua heartbeat terlewat.
    private const ONLINE_WINDOW_SECONDS = 90;

    public function index(Request $request)
    {
        $user = $request->user();
        $query = DB::table('personal_access_tokens as pat')
            ->join('users as u', 'u.user_id', '=', 'pat.tokenable_id')
            ->where('pat.tokenable_type', User::class)
            ->whereNotNull('pat.last_used_at')
            ->where('pat.last_used_at', '>=', now()->subSeconds(self::ONLINE_WINDOW_SECONDS));

        if ($user->sekolah_id) {
            $query->where('u.sekolah_id', $user->sekolah_id);
        }

        $total = (clone $query)->distinct()->count('u.user_id');

        if (! $this->bolehLihatDetail($user, $request)) {
            return response()->json(['total' => $total]);
        }

        $users = (clone $query)
            ->groupBy('u.user_id', 'u.name', 'u.guru_id', 'u.peserta_didik_id')
            ->selectRaw('u.user_id, u.name, u.guru_id, u.peserta_didik_id, MAX(pat.last_used_at) as last_seen_at')
            ->orderBy('u.name')
            ->limit(50)
            ->get()
            ->map(fn ($row) => [
                'user_id' => $row->user_id,
                'name' => $row->name,
                'role' => $row->guru_id ? 'Guru' : ($row->peserta_didik_id ? 'Siswa' : 'Admin/TU'),
            ]);

        return response()->json([
            'total' => $total,
            'users' => $users,
        ]);
    }

    public function heartbeat()
    {
        return response()->noContent();
    }

    private function bolehLihatDetail($user, Request $request): bool
    {
        $periode = $request->input('periode_aktif');

        if (! $periode) {
            $periode = Semester::where('periode_aktif', 1)->value('nama');
        }

        return $periode && $user->hasRole(['admin', 'tu'], $periode);
    }
}
