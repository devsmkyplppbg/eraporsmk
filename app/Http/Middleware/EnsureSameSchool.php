<?php

namespace App\Http\Middleware;

use App\Models\AnggotaRombel;
use App\Models\Pembelajaran;
use App\Models\PraktikKerjaLapangan;
use App\Models\RombonganBelajar;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * File rapor hanya boleh diakses untuk sekolah milik pengguna.
 * Parameter ID dicek ke pemiliknya, bukan hanya parameter sekolah_id.
 */
class EnsureSameSchool
{
    public function handle(Request $request, Closure $next): Response
    {
        $school = $request->user()?->sekolah_id;
        abort_unless($school, 403);

        $routeSchool = $request->route('sekolah_id');
        if ($routeSchool !== null) {
            abort_unless((string) $routeSchool === (string) $school, 403);
        }

        if ($id = $request->route('rombongan_belajar_id')) {
            abort_unless(RombonganBelajar::whereKey($id)->where('sekolah_id', $school)->exists(), 403);
        }

        if ($id = $request->route('anggota_rombel_id')) {
            abort_unless(AnggotaRombel::whereKey($id)->where('sekolah_id', $school)->exists(), 403);
        }

        if ($id = $request->route('pembelajaran_id')) {
            abort_unless(Pembelajaran::whereKey($id)->where('sekolah_id', $school)->exists(), 403);
        }

        if ($id = $request->route('pkl_id')) {
            abort_unless(
                PraktikKerjaLapangan::whereKey($id)
                    ->whereHas('rombongan_belajar', fn ($query) => $query->where('sekolah_id', $school))
                    ->exists(),
                403
            );
        }

        if ($id = $request->route('peserta_didik_id')) {
            abort_unless(
                AnggotaRombel::where('peserta_didik_id', $id)->where('sekolah_id', $school)->exists(),
                403
            );
        }

        return $next($request);
    }
}
