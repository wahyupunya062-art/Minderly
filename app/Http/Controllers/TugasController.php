<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\Kategori;
use App\Services\PrioritasService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TugasController extends Controller
{
    /**
     * Query dasar untuk tugas pribadi.
     * Tugas yang sudah terhubung dengan team_tugas
     * tidak akan ditampilkan di manajemen tugas pribadi.
     */
    private function tugasPribadi()
    {
        $idPengguna = auth()->user()->id_pengguna;

        return Tugas::where('tugas.id_pengguna', $idPengguna)
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('team_tugas')
                    ->whereColumn(
                        'team_tugas.id_tugas',
                        'tugas.id_tugas'
                    );
            });
    }

    /**
     * Menampilkan daftar tugas pribadi.
     */
    public function index(Request $request)
    {
        // ==========================================
        // STATISTIK TUGAS PRIBADI
        // ==========================================

        $totalTugas = $this->tugasPribadi()->count();

        $tugasAktif = $this->tugasPribadi()
            ->whereIn('status', [
                'Belum Mulai',
                'Sedang Dikerjakan',
            ])
            ->count();

        $tugasSelesai = $this->tugasPribadi()
            ->where('status', 'Selesai')
            ->count();

        $prioritasTinggi = $this->tugasPribadi()
            ->where('status', '!=', 'Selesai')
            ->where(function ($q) {
                $q->where('skor_prioritas', '>=', 80)
                    ->orWhere(function ($sub) {
                        $sub->whereNotNull('deadline')
                            ->whereDate('deadline', '<', today());
                    });
            })
            ->count();

        // ==========================================
        // QUERY DAFTAR TUGAS PRIBADI
        // ==========================================

        $query = $this->tugasPribadi();

        // ==========================================
        // PENCARIAN TUGAS
        // ==========================================

        $search = trim($request->input('search', ''));

        if ($search !== '') {

            $kata = mb_strtolower($search);

            $query->where(function ($q) use ($search, $kata) {

                $q->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $search . '%')
                    ->orWhere('status', 'like', '%' . $search . '%')
                    ->orWhere('penanggung_jawab', 'like', '%' . $search . '%')
                    ->orWhereIn('id_kategori', function ($sub) use ($search) {
                        $sub->select('id_kategori')
                            ->from('kategori')
                            ->where(
                                'nama_kategori',
                                'like',
                                '%' . $search . '%'
                            );
                    });

                // Pencarian berdasarkan prioritas.
                if (in_array($kata, ['tinggi', 'prioritas tinggi'], true)) {

                    $q->orWhere('skor_prioritas', '>=', 80);

                } elseif (in_array($kata, ['sedang', 'prioritas sedang'], true)) {

                    $q->orWhere(function ($p) {
                        $p->where('skor_prioritas', '>=', 50)
                            ->where('skor_prioritas', '<', 80);
                    });

                } elseif (in_array($kata, ['rendah', 'prioritas rendah'], true)) {

                    $q->orWhere('skor_prioritas', '<', 50);
                }

                // Pencarian berdasarkan tanggal.
                foreach (['Y-m-d', 'd-m-Y', 'd/m/Y'] as $format) {

                    try {
                        $tanggal = Carbon::createFromFormat(
                            '!' . $format,
                            $search
                        );

                        if (
                            $tanggal &&
                            $tanggal->format($format) === $search
                        ) {
                            $q->orWhereDate(
                                'deadline',
                                $tanggal->toDateString()
                            );

                            break;
                        }

                    } catch (\Throwable $e) {
                        // Abaikan format tanggal yang tidak valid.
                    }
                }
            });
        }

        // ==========================================
        // FILTER TUGAS
        // ==========================================

        $status = $request->input('status');
        $kataCari = mb_strtolower(trim($search));

        if (in_array($status, ['selesai', 'Selesai'], true)) {

            $query->where('status', 'Selesai');

        } elseif ($status === 'aktif') {

            $query->whereIn('status', [
                'Belum Mulai',
                'Sedang Dikerjakan',
            ]);

        } elseif (
            $request->input('terlambat') == '1' ||
            $status === 'terlambat'
        ) {

            $query->where('status', '!=', 'Selesai')
                ->whereNotNull('deadline')
                ->whereDate('deadline', '<', today());

        } elseif ($kataCari === 'selesai') {

            $query->where('status', 'Selesai');

        } else {

            // Default: tampilkan tugas yang belum selesai.
            $query->where('status', '!=', 'Selesai');
        }

        // ==========================================
        // PENGURUTAN TUGAS
        // ==========================================

        $sort = $request->input('sort', 'prioritas');

        if ($sort === 'deadline') {

            $query->orderBy('deadline', 'asc');

        } elseif ($sort === 'terbaru') {

            $query->orderBy('dibuat_pada', 'desc');

        } elseif ($sort === 'terlama') {

            $query->orderBy('dibuat_pada', 'asc');

        } else {

            // Tugas terlambat ditampilkan terlebih dahulu.
            $query->orderByRaw(
                "CASE
                    WHEN deadline IS NOT NULL
                    AND deadline < ?
                    AND status != 'Selesai'
                    THEN 1
                    ELSE 0
                END DESC",
                [today()->toDateString()]
            );

            $query->orderBy('skor_prioritas', 'desc');
        }

        // ==========================================
        // AMBIL DATA
        // ==========================================

        $tugas = $query->get();

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('tugas.index', compact(
            'tugas',
            'kategori',
            'totalTugas',
            'tugasAktif',
            'tugasSelesai',
            'prioritasTinggi'
        ));
    }

    /**
     * Form tambah tugas pribadi.
     */
    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('tugas.tambah', compact('kategori'));
    }

    /**
     * Menyimpan tugas pribadi.
     */
    public function store(Request $request, PrioritasService $prioritas)
    {
        $request->validate([
            'judul' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'deadline' => 'required|date',
            'tingkat_kesulitan' => 'required|integer|min:1|max:5',
            'dampak' => 'required|integer|min:1|max:10',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'penanggung_jawab' => 'nullable|string|max:100',
        ]);

        $kategori = Kategori::findOrFail($request->id_kategori);

        $penanggungJawab = null;

        if ($kategori->nama_kategori === 'Kelompok') {
            $penanggungJawab = $request->penanggung_jawab;
        }

        $score = $prioritas->hitung(
            $request->deadline,
            $request->tingkat_kesulitan,
            $request->dampak
        );

        Tugas::create([
            'id_pengguna' => auth()->user()->id_pengguna,
            'id_kategori' => $request->id_kategori,
            'penanggung_jawab' => $penanggungJawab,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
            'tingkat_kesulitan' => $request->tingkat_kesulitan,
            'dampak' => $request->dampak,
            'skor_prioritas' => $score,
            'status' => 'Belum Mulai',
        ]);

        return redirect()
            ->route('tugas.index')
            ->with('success', 'Tugas pribadi berhasil ditambahkan.');
    }

    /**
     * Form edit tugas pribadi.
     */
    public function edit($id)
    {
        $tugas = $this->tugasPribadi()
            ->where('id_tugas', $id)
            ->firstOrFail();

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('tugas.edit', compact('tugas', 'kategori'));
    }

    /**
     * Memperbarui tugas pribadi.
     */
    public function update(
        Request $request,
        $id,
        PrioritasService $prioritas
    ) {
        $request->validate([
            'judul' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'deadline' => 'required|date',
            'tingkat_kesulitan' => 'required|integer|min:1|max:5',
            'dampak' => 'required|integer|min:1|max:10',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'penanggung_jawab' => 'nullable|string|max:100',
            'status' => 'required|in:Belum Mulai,Sedang Dikerjakan,Selesai',
        ]);

        $tugas = $this->tugasPribadi()
            ->where('id_tugas', $id)
            ->firstOrFail();

        $kategori = Kategori::findOrFail($request->id_kategori);

        $penanggungJawab = null;

        if ($kategori->nama_kategori === 'Kelompok') {
            $penanggungJawab = $request->penanggung_jawab;
        }

        $score = $prioritas->hitung(
            $request->deadline,
            $request->tingkat_kesulitan,
            $request->dampak
        );

        $tugas->update([
            'id_kategori' => $request->id_kategori,
            'penanggung_jawab' => $penanggungJawab,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
            'tingkat_kesulitan' => $request->tingkat_kesulitan,
            'dampak' => $request->dampak,
            'skor_prioritas' => $score,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('tugas.index')
            ->with('success', 'Tugas pribadi berhasil diperbarui.');
    }

    /**
     * Menghapus tugas pribadi.
     */
    public function destroy($id)
    {
        $tugas = $this->tugasPribadi()
            ->where('id_tugas', $id)
            ->firstOrFail();

        $tugas->delete();

        return redirect()
            ->route('tugas.index')
            ->with('success', 'Tugas pribadi berhasil dihapus.');
    }
}
