<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Pengguna;
use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TeamController extends Controller
{
    // ==========================================
    // CEK PENGGUNA LOGIN
    // ==========================================
    private function penggunaLogin()
    {
        $pengguna = auth()->user();

        abort_unless(
            $pengguna instanceof Pengguna,
            403,
            'Silakan login menggunakan akun Minderly.'
        );

        return $pengguna;
    }

    // ==========================================
    // CEK OWNER TIM
    // ==========================================
    private function cekOwner(Team $team, Pengguna $pengguna)
    {
        abort_unless(
            (int) $team->owner_id === (int) $pengguna->id_pengguna,
            403,
            'Hanya pemilik tim yang dapat melakukan tindakan ini.'
        );
    }

    // ==========================================
    // CEK AKSES TIM
    // ==========================================
    private function cekAkses(Team $team, Pengguna $pengguna)
    {
        $bolehAkses =
            (int) $team->owner_id === (int) $pengguna->id_pengguna
            || $team->members()
                ->where('user_id', $pengguna->id_pengguna)
                ->exists();

        abort_unless(
            $bolehAkses,
            403,
            'Kamu tidak memiliki akses ke tim ini.'
        );
    }

    // ==========================================
    // DAFTAR TIM
    // ==========================================
    public function index()
    {
        $pengguna = $this->penggunaLogin();

        $teams = Team::withCount('members')
            ->where(function ($query) use ($pengguna) {
                $query->where(
                    'owner_id',
                    $pengguna->id_pengguna
                );

                $query->orWhereHas('members', function ($memberQuery) use ($pengguna) {
                    $memberQuery->where(
                        'user_id',
                        $pengguna->id_pengguna
                    );
                });
            })
            ->latest()
            ->get();

        $totalTim = $teams->count();

        $totalAnggota = $teams->sum(function ($team) {
            return (int) $team->members_count + 1;
        });

        return view('teams.index', compact(
            'teams',
            'totalTim',
            'totalAnggota'
        ));
    }

    // ==========================================
    // FORM BUAT TIM
    // ==========================================
    public function create()
    {
        $this->penggunaLogin();

        return view('teams.create');
    }

    // ==========================================
    // SIMPAN TIM BARU
    // ==========================================
    public function store(Request $request)
    {
        $pengguna = $this->penggunaLogin();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Nama tim wajib diisi.',
            'name.max' => 'Nama tim maksimal 100 karakter.',
        ]);

        $validated['owner_id'] = $pengguna->id_pengguna;

        $team = Team::create($validated);

        return redirect()
            ->route('teams.show', $team->id)
            ->with(
                'success',
                'Tim berhasil dibuat. Silakan tambahkan anggota dan buat proyek.'
            );
    }

    // ==========================================
    // DETAIL TIM
    // ==========================================
    public function show(Team $team)
    {
        $pengguna = $this->penggunaLogin();

        $this->cekAkses($team, $pengguna);

        $team->load([
            'members.pengguna',
            'owner',
            'projects',
        ]);

        $projects = $team->projects;

        $totalProyek = $projects->count();

        $totalAnggota = $team->members->count() + 1;

        return view('teams.show', compact(
            'team',
            'projects',
            'totalProyek',
            'totalAnggota'
        ));
    }

    // ==========================================
    // HALAMAN MANAJEMEN PROYEK TIM
    // ==========================================
    
public function projects(Team $team)
{
    $pengguna = $this->penggunaLogin();

    // Owner dan anggota boleh melihat proyek tim.
    $this->cekAkses($team, $pengguna);

    // Ambil anggota dan proyek milik tim yang dipilih.
    $team->load([
        'members',
        'projects.teams'
    ]);

    $proyek = $team->projects
        ->sortByDesc('id_proyek')
        ->values();

    // Ambil tim untuk konsistensi variabel view.
    $teams = collect([$team]);

    $selectedTeam = $team;

    $totalProyek = $proyek->count();

    $totalAnggota = $team->members->count() + 1;

    $isOwner = (int) $team->owner_id
        === (int) $pengguna->id_pengguna;

    // Gunakan kembali halaman Manajemen Proyek lama.
    return view('proyek.index', compact(
        'team',
        'teams',
        'proyek',
        'selectedTeam',
        'totalProyek',
        'totalAnggota',
        'isOwner'
    ));
}

    // ==========================================
    // EDIT NAMA TIM
    // ==========================================
    public function update(Request $request, Team $team)
    {
        $pengguna = $this->penggunaLogin();

        $this->cekOwner($team, $pengguna);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
        ], [
            'name.required' => 'Nama tim wajib diisi.',
            'name.max' => 'Nama tim maksimal 100 karakter.',
        ]);

        $team->update([
            'name' => $validated['name'],
        ]);

        return redirect()
            ->route('teams.show', $team->id)
            ->with('success', 'Nama tim berhasil diperbarui.');
    }

    // ==========================================
    // TAMBAH ANGGOTA BERDASARKAN EMAIL
    // ==========================================
    public function addMember(Request $request, Team $team)
    {
        $pengguna = $this->penggunaLogin();

        $this->cekOwner($team, $pengguna);

        $validated = $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email anggota wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $calonAnggota = Pengguna::where(
            'email',
            $validated['email']
        )->first();

        if (!$calonAnggota) {
            return back()
                ->withInput()
                ->withErrors([
                    'email' => 'Email tersebut belum terdaftar di Minderly.',
                ]);
        }

        if (
            (int) $calonAnggota->id_pengguna
            === (int) $team->owner_id
        ) {
            return back()->withErrors([
                'email' => 'Pemilik tim tidak perlu ditambahkan sebagai anggota.',
            ]);
        }

        $sudahMenjadiAnggota = $team->members()
            ->where('user_id', $calonAnggota->id_pengguna)
            ->exists();

        if ($sudahMenjadiAnggota) {
            return back()->withErrors([
                'email' => 'Pengguna tersebut sudah menjadi anggota tim.',
            ]);
        }

        $team->members()->create([
            'user_id' => $calonAnggota->id_pengguna,
            'role' => 'member',
        ]);

        return redirect()
            ->route('teams.show', $team->id)
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    // ==========================================
    // HAPUS ANGGOTA
    // ==========================================
    public function removeMember(Team $team, $member)
    {
        $pengguna = $this->penggunaLogin();

        $this->cekOwner($team, $pengguna);

        $anggota = $team->members()
            ->where('id', $member)
            ->firstOrFail();

        abort_if(
            (int) $anggota->user_id === (int) $team->owner_id,
            403,
            'Pemilik tim tidak dapat dihapus.'
        );

        DB::transaction(function () use ($team, $anggota) {
            $team->tugasTim()
                ->where('id_pengguna', $anggota->user_id)
                ->delete();

            $anggota->delete();
        });

        return redirect()
            ->route('teams.show', $team->id)
            ->with('success', 'Anggota berhasil dikeluarkan dari tim.');
    }

    // ==========================================
    // BUAT TAUTAN UNDANGAN
    // ==========================================
    public function generateInvite(Team $team)
    {
        $pengguna = $this->penggunaLogin();

        $this->cekOwner($team, $pengguna);

        if (!$team->invite_token) {
            $team->invite_token = Str::random(40);
            $team->save();
        }

        $inviteUrl = url('/teams/invite/' . $team->invite_token);

        return redirect()
            ->route('teams.show', $team->id)
            ->with('invite_url', $inviteUrl)
            ->with('success', 'Tautan undangan berhasil dibuat.');
    }

    // ==========================================
    // BERGABUNG MELALUI TAUTAN UNDANGAN
    // ==========================================
    public function joinByInvite(string $token)
    {
        $pengguna = $this->penggunaLogin();

        $team = Team::where(
            'invite_token',
            $token
        )->firstOrFail();

        if (
            (int) $team->owner_id
            === (int) $pengguna->id_pengguna
        ) {
            return redirect()
                ->route('teams.show', $team->id)
                ->with('success', 'Kamu adalah pemilik tim ini.');
        }

        $sudahMenjadiAnggota = $team->members()
            ->where('user_id', $pengguna->id_pengguna)
            ->exists();

        if (!$sudahMenjadiAnggota) {
            $team->members()->create([
                'user_id' => $pengguna->id_pengguna,
                'role' => 'member',
            ]);
        }

        return redirect()
            ->route('teams.show', $team->id)
            ->with(
                'success',
                $sudahMenjadiAnggota
                    ? 'Kamu sudah menjadi anggota tim ini.'
                    : 'Berhasil bergabung ke tim ' . $team->name . '!'
            );
    }

    // ==========================================
    // BUAT PROYEK DALAM TIM
    // ==========================================
    public function storeProject(Request $request, Team $team)
    {
        $pengguna = $this->penggunaLogin();

        // Hanya owner yang boleh membuat proyek.
        $this->cekOwner($team, $pengguna);

        $validated = $request->validate([
            'nama_proyek' => 'required|string|max:150',
            'deskripsi' => 'required|string|min:20',
        ], [
            'nama_proyek.required' => 'Nama proyek wajib diisi.',
            'nama_proyek.max' => 'Nama proyek maksimal 150 karakter.',
            'deskripsi.required' => 'Deskripsi proyek wajib diisi.',
            'deskripsi.min' => 'Deskripsi proyek minimal 20 karakter.',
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

            // Hubungkan proyek dengan tim.
            $team->projects()->attach($proyek->id_proyek);
        });

        // Setelah membuat proyek, kembali ke halaman
        // Manajemen Proyek tim yang sama.
        return redirect()
            ->route('teams.projects.index', $team->id)
            ->with(
                'success',
                'Proyek berhasil dibuat dan dihubungkan dengan tim.'
            );
    }

    // ==========================================
    // HAPUS TIM
    // ==========================================
    public function destroy(Team $team)
    {
        $pengguna = $this->penggunaLogin();

        $this->cekOwner($team, $pengguna);

        DB::transaction(function () use ($team) {

            // Hapus relasi proyek dan tim.
            DB::table('project_teams')
                ->where('team_id', $team->id)
                ->delete();

            // Hapus pembagian tugas tim.
            DB::table('team_tugas')
                ->where('team_id', $team->id)
                ->delete();

            // Hapus pesan chat jika tabel tersedia.
            if (Schema::hasTable('team_messages')) {
                DB::table('team_messages')
                    ->where('team_id', $team->id)
                    ->delete();
            }

            // Hapus anggota.
            $team->members()->delete();

            // Hapus tim.
            $team->delete();
        });

        return redirect()
            ->route('teams.index')
            ->with('success', 'Tim berhasil dihapus.');
    }
}
