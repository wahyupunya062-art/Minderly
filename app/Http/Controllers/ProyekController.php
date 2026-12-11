<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use App\Models\Team;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProyekController extends Controller
{
    // ==========================================
    // MENAMPILKAN DAFTAR PROYEK
    // ==========================================

    public function index()
    {
        $pengguna = auth()->user();

        abort_unless(
            $pengguna instanceof Pengguna,
            403,
            'Silakan login terlebih dahulu.'
        );

        // Ambil tim yang dimiliki atau diikuti pengguna.
        $teams = Team::withCount('members')
            ->where(function ($query) use ($pengguna) {
                $query->where(
                    'owner_id',
                    $pengguna->id_pengguna
                )->orWhereHas('members', function ($memberQuery) use ($pengguna) {
                    $memberQuery->where(
                        'user_id',
                        $pengguna->id_pengguna
                    );
                });
            })
            ->orderBy('name')
            ->get();

        $teamIds = $teams->pluck('id');

        // Ambil proyek yang dibuat sendiri atau
        // terhubung dengan tim yang diikuti.
        $proyek = Proyek::with('teams')
            ->where(function ($query) use ($pengguna, $teamIds) {

                $query->where(
                    'id_pembuat',
                    $pengguna->id_pengguna
                );

                if ($teamIds->isNotEmpty()) {
                    $query->orWhereHas('teams', function ($teamQuery) use ($teamIds) {
                        $teamQuery->whereIn(
                            'teams.id',
                            $teamIds
                        );
                    });
                }

            })
            ->orderByDesc('id_proyek')
            ->get();

        return view('proyek.index', compact(
            'proyek',
            'teams'
        ));
    }


    // ==========================================
    // FORM BUAT PROYEK LAMA
    // TETAP DIPERTAHANKAN
    // ==========================================

   

public function create(Request $request)
{
    $pengguna = auth()->user();

    // Ambil tim yang dimiliki atau diikuti pengguna.
    $teams = Team::where(function ($query) use ($pengguna) {
        $query->where('owner_id', $pengguna->id_pengguna)
            ->orWhereHas('members', function ($memberQuery) use ($pengguna) {
                $memberQuery->where(
                    'user_id',
                    $pengguna->id_pengguna
                );
            });
    })->orderBy('name')->get();

    // Default tidak ada tim terpilih.
    $selectedTeam = null;

    // Jika masuk dari halaman detail tim.
    if ($request->filled('team_id')) {

        $selectedTeam = $teams->firstWhere(
            'id',
            $request->input('team_id')
        );

        abort_unless(
            $selectedTeam,
            403,
            'Kamu tidak memiliki akses ke tim ini.'
        );
    }

    return view('proyek.create', compact(
        'teams',
        'selectedTeam'
    ));
}


    // ==========================================
    // MENYIMPAN PROYEK BARU
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_proyek' => 'required|string|max:255',
            'deskripsi' => 'required|string|min:20',
            'team_id' => 'required|integer|exists:teams,id',
        ], [
            'nama_proyek.required' => 'Nama proyek wajib diisi.',
            'deskripsi.required' => 'Deskripsi proyek wajib diisi.',
            'deskripsi.min' => 'Deskripsi proyek minimal 20 karakter.',
            'team_id.required' => 'Silakan pilih tim terlebih dahulu.',
        ]);

        $pengguna = auth()->user();

        abort_unless(
            $pengguna instanceof Pengguna,
            403,
            'Silakan login terlebih dahulu.'
        );

        // Hanya owner tim yang boleh membuat proyek.
        $team = Team::where('id', $validated['team_id'])
            ->where('owner_id', $pengguna->id_pengguna)
            ->firstOrFail();

        $proyek = DB::transaction(function () use (
            $validated,
            $pengguna,
            $team
        ) {

            $proyek = Proyek::create([
                'nama_proyek' => $validated['nama_proyek'],
                'deskripsi' => $validated['deskripsi'],
                'id_pembuat' => $pengguna->id_pengguna,
            ]);

            // Hubungkan proyek dengan tim.
            DB::table('project_teams')->insert([
                'id_proyek' => $proyek->id_proyek,
                'team_id' => $team->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $proyek;
        });

        return redirect()
            ->route('proyek.index')
            ->with(
                'success',
                'Proyek berhasil dibuat dan dihubungkan dengan tim.'
            );
    }


    // ==========================================
    // MEMBUAT PROYEK LANGSUNG DARI HALAMAN TIM
    // FUNGSI LAMA TETAP DIPERTAHANKAN
    // ==========================================

    public function storeForTeam(
        Request $request,
        Team $team
    ) {
        $pengguna = auth()->user();

        abort_unless(
            $pengguna instanceof Pengguna
            && (int) $team->owner_id === (int) $pengguna->id_pengguna,
            403,
            'Hanya owner yang dapat membuat proyek.'
        );

        $validated = $request->validate([
            'nama_proyek' => 'required|string|max:255',
            'deskripsi' => 'required|string|min:20',
        ]);

        DB::transaction(function () use (
            $validated,
            $pengguna,
            $team
        ) {

            $proyek = Proyek::create([
                'nama_proyek' => $validated['nama_proyek'],
                'deskripsi' => $validated['deskripsi'],
                'id_pembuat' => $pengguna->id_pengguna,
            ]);

            DB::table('project_teams')->insert([
                'id_proyek' => $proyek->id_proyek,
                'team_id' => $team->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('proyek.index')
            ->with(
                'success',
                'Proyek berhasil dibuat. Silakan lakukan analisis pembagian tugas.'
            );
    }


    // ==========================================
    // DETAIL PROYEK
    // OWNER DAN ANGGOTA TIM DAPAT MELIHAT
    // ==========================================

    public function show($id)
    {
        $pengguna = auth()->user();

        abort_unless(
            $pengguna instanceof Pengguna,
            403,
            'Silakan login terlebih dahulu.'
        );

        $proyek = Proyek::with([
            'teams.members.pengguna',
            'teams.owner'
        ])
        ->where('id_proyek', $id)
        ->where(function ($query) use ($pengguna) {

            // Pembuat proyek dapat mengakses.
            $query->where(
                'id_pembuat',
                $pengguna->id_pengguna
            );

            // Owner dan anggota tim terkait juga dapat mengakses.
            $query->orWhereHas('teams', function ($teamQuery) use ($pengguna) {

                $teamQuery->where(function ($accessQuery) use ($pengguna) {

                    $accessQuery->where(
                        'owner_id',
                        $pengguna->id_pengguna
                    );

                    $accessQuery->orWhereHas('members', function ($memberQuery) use ($pengguna) {
                        $memberQuery->where(
                            'user_id',
                            $pengguna->id_pengguna
                        );
                    });

                });

            });

        })
        ->firstOrFail();

        return view('proyek.show', compact('proyek'));
    }
}
