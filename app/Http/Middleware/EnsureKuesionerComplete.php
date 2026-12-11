<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ProfilPengguna;
use Symfony\Component\HttpFoundation\Response;

class EnsureKuesionerComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan pengguna sudah login.
        if (!Auth::check()) {
            return $next($request);
        }

        // Halaman kuesioner harus tetap bisa diakses.
        if ($request->routeIs(
            'kuesioner.create',
            'kuesioner.store',
            'logout'
        )) {
            return $next($request);
        }

        $pengguna = Auth::user();

        $profil = ProfilPengguna::where(
            'id_pengguna',
            $pengguna->id_pengguna
        )->first();

        // Seluruh kompetensi yang wajib diisi.
        $kolomKompetensi = [
            'riset',
            'menulis',
            'desain',
            'presentasi',
            'analisis',
            'pemecahan_masalah',
            'memahami_instruksi',
            'kreativitas',
            'penguasaan_teknologi',
            'ketelitian',
            'komunikasi',
            'kolaborasi',
            'kepemimpinan',
            'perencanaan',
            'disiplin_deadline',
            'mandiri',
            'prioritas',
            'adaptasi',
            'waktu_tersedia',
            'beban_kerja',
            'kualitas_pekerjaan',
        ];

        $profilLengkap = $profil !== null;

        if ($profilLengkap) {
            foreach ($kolomKompetensi as $kolom) {

                $nilai = $profil->{$kolom};

                if (
                    $nilai === null ||
                    $nilai < 1 ||
                    $nilai > 5
                ) {
                    $profilLengkap = false;
                    break;
                }
            }
        }

        // Jika belum lengkap, arahkan ke kuesioner.
        if (!$profilLengkap) {
            return redirect()
                ->route('kuesioner.create')
                ->with(
                    'warning',
                    'Lengkapi seluruh kuesioner kompetensi terlebih dahulu sebelum menggunakan aplikasi.'
                );
        }

        return $next($request);
    }
}
