<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $hariIni = today();
        $batasNotifikasi = $hariIni->copy()->addDays(3);

        $idPengguna = auth()->user()->id_pengguna;

        // ==========================================
        // FILTER PERIODE
        // ==========================================

        $periode = $request->input(
            'periode',
            now()->format('Y-m')
        );

        $tanggalAwal = null;
        $tanggalAkhir = null;

        if ($periode === 'semua') {

            // Semua periode.

        } elseif (preg_match('/^\d{4}-\d{2}$/', $periode)) {

            $tahun = (int) substr($periode, 0, 4);
            $bulan = (int) substr($periode, 5, 2);

            abort_unless(
                $bulan >= 1 && $bulan <= 12,
                400,
                'Periode tidak valid.'
            );

            $tanggalAwal = Carbon::create(
                $tahun,
                $bulan,
                1
            )->startOfMonth();

            $tanggalAkhir = $tanggalAwal->copy()->endOfMonth();

        } elseif (preg_match('/^tahun-(\d{4})$/', $periode, $match)) {

            $tahun = (int) $match[1];

            abort_unless(
                $tahun >= 2000 && $tahun <= now()->year,
                400,
                'Tahun tidak valid.'
            );

            $tanggalAwal = Carbon::create($tahun, 1, 1)
                ->startOfDay();

            $tanggalAkhir = Carbon::create($tahun, 12, 31)
                ->endOfDay();

        } else {

            abort(400, 'Pilihan periode tidak valid.');
        }

        // ==========================================
        // TOTAL PROYEK YANG DIIKUTI PENGGUNA
        // ==========================================

        $teamIds = Team::query()
            ->where('owner_id', $idPengguna)
            ->orWhereHas('members', function ($query) use ($idPengguna) {
                $query->where('user_id', $idPengguna);
            })
            ->select('id');

        $totalProyek = DB::table('project_teams')
            ->whereIn('team_id', $teamIds)
            ->distinct()
            ->count('id_proyek');

        // ==========================================
        // QUERY DASAR TUGAS PRIBADI
        // ==========================================

        $tugasSaya = function () use ($idPengguna) {

            return Tugas::query()
                ->where('tugas.id_pengguna', $idPengguna)

                // Keluarkan tugas proyek.
                ->whereNotExists(function ($query) {

                    $query->selectRaw('1')
                        ->from('team_tugas')
                        ->whereColumn(
                            'team_tugas.id_tugas',
                            'tugas.id_tugas'
                        );

                });
        };

        // ==========================================
        // QUERY TUGAS BERDASARKAN PERIODE
        // ==========================================

        $tugasPeriode = function () use (
            $tugasSaya,
            $tanggalAwal,
            $tanggalAkhir
        ) {

            $query = $tugasSaya();

            if ($tanggalAwal && $tanggalAkhir) {

                $query->whereBetween(
                    'tugas.dibuat_pada',
                    [
                        $tanggalAwal,
                        $tanggalAkhir
                    ]
                );
            }

            return $query;
        };

        // ==========================================
        // STATISTIK UTAMA
        // HANYA BERDASARKAN PERIODE
        // ==========================================

        $totalTugas = $tugasPeriode()->count();

        $belumMulai = $tugasPeriode()
            ->where('status', 'Belum Mulai')
            ->count();

        $dalamProses = $tugasPeriode()
            ->where('status', 'Sedang Dikerjakan')
            ->count();

        $selesai = $tugasPeriode()
            ->where('status', 'Selesai')
            ->count();

        $tugasAktifCount = $tugasPeriode()
            ->whereIn('status', [
                'Belum Mulai',
                'Sedang Dikerjakan',
            ])
            ->count();

        $lewatTenggat = $tugasPeriode()
            ->where('status', '!=', 'Selesai')
            ->whereNotNull('deadline')
            ->whereDate('deadline', '<', $hariIni)
            ->count();

        $prioritasTinggi = $tugasPeriode()
            ->where('status', '!=', 'Selesai')
            ->where(function ($query) use ($hariIni) {

                $query->where('skor_prioritas', '>=', 80)
                    ->orWhere(function ($sub) use ($hariIni) {

                        $sub->whereNotNull('deadline')
                            ->whereDate('deadline', '<', $hariIni);

                    });
            })
            ->count();

        // ==========================================
        // DISTRIBUSI PRIORITAS
        // ==========================================

        $jumlahPrioritasTinggi = $tugasPeriode()
            ->whereNotNull('skor_prioritas')
            ->where('skor_prioritas', '>=', 80)
            ->count();

        $jumlahPrioritasSedang = $tugasPeriode()
            ->where('skor_prioritas', '>=', 50)
            ->where('skor_prioritas', '<', 80)
            ->count();

        $jumlahPrioritasRendah = $tugasPeriode()
            ->whereNotNull('skor_prioritas')
            ->where('skor_prioritas', '<', 50)
            ->count();

        $jumlahPrioritasBelumDihitung = $tugasPeriode()
            ->whereNull('skor_prioritas')
            ->count();

        // ==========================================
        // DIAGRAM STATUS
        // ==========================================

        $diagramStatus = [
            'labels' => [
                'Belum Mulai',
                'Sedang Dikerjakan',
                'Selesai',
            ],
            'data' => [
                $belumMulai,
                $dalamProses,
                $selesai,
            ],
        ];

        // ==========================================
        // DIAGRAM PRIORITAS
        // ==========================================

        $diagramPrioritas = [
            'labels' => [
                'Tinggi',
                'Sedang',
                'Rendah',
                'Belum dihitung',
            ],
            'data' => [
                $jumlahPrioritasTinggi,
                $jumlahPrioritasSedang,
                $jumlahPrioritasRendah,
                $jumlahPrioritasBelumDihitung,
            ],
        ];

        // ==========================================
        // PENGINGAT DEADLINE
        // SELURUH TUGAS PRIBADI
        // ==========================================

        $reminders = $tugasSaya()
            ->whereIn('status', [
                'Belum Mulai',
                'Sedang Dikerjakan',
            ])
            ->whereNotNull('deadline')
            ->whereDate('deadline', '>=', $hariIni)
            ->whereDate(
                'deadline',
                '<=',
                $hariIni->copy()->addDays(7)
            )
            ->orderBy('deadline')
            ->orderByDesc('skor_prioritas')
            ->limit(5)
            ->get();

        // ==========================================
        // NOTIFIKASI
        // SELURUH TUGAS PRIBADI
        // ==========================================

        $notifikasiQuery = $tugasSaya()
            ->whereIn('status', [
                'Belum Mulai',
                'Sedang Dikerjakan',
            ])
            ->where(function ($query) use (
                $hariIni,
                $batasNotifikasi
            ) {

                $query->where(function ($deadlineQuery) use (
                    $hariIni,
                    $batasNotifikasi
                ) {

                    $deadlineQuery
                        ->whereNotNull('deadline')
                        ->whereDate(
                            'deadline',
                            '<=',
                            $batasNotifikasi
                        );

                })->orWhere('skor_prioritas', '>=', 80);

            });

        $jumlahNotifikasi = (clone $notifikasiQuery)->count();

        $notifikasi = $notifikasiQuery
            ->orderByRaw(
                'CASE
                    WHEN deadline IS NOT NULL AND deadline < ? THEN 3
                    WHEN deadline = ? THEN 2
                    WHEN deadline IS NOT NULL AND deadline <= ? THEN 1
                    ELSE 0
                END DESC',
                [
                    $hariIni->toDateString(),
                    $hariIni->toDateString(),
                    $batasNotifikasi->toDateString(),
                ]
            )
            ->orderByDesc('skor_prioritas')
            ->orderBy('deadline')
            ->limit(5)
            ->get();

        // ==========================================
        // DAFTAR TUGAS AKTIF
        // SELURUH TUGAS PRIBADI
        // ==========================================

        $tugasAktif = $tugasSaya()
            ->whereIn('status', [
                'Belum Mulai',
                'Sedang Dikerjakan',
            ])
            ->orderByRaw(
                'CASE
                    WHEN deadline IS NOT NULL
                    AND deadline < ?
                    THEN 1 ELSE 0
                END DESC',
                [$hariIni->toDateString()]
            )
            ->orderByDesc('skor_prioritas')
            ->orderBy('deadline')
            ->limit(8)
            ->get();

        // ==========================================
        // KIRIM DATA KE DASHBOARD
        // ==========================================

        return view('dashboard', compact(
            'totalTugas',
            'totalProyek',
            'belumMulai',
            'dalamProses',
            'selesai',
            'tugasAktifCount',
            'lewatTenggat',
            'prioritasTinggi',
            'diagramStatus',
            'diagramPrioritas',
            'reminders',
            'notifikasi',
            'jumlahNotifikasi',
            'tugasAktif',
            'periode'
        ));
    }
}
