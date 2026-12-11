<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Proyek;
use App\Models\Tugas;
use App\Models\TeamTugas;
use App\Models\ProfilPengguna;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AutoTeamController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Memeriksa hak akses owner
    |--------------------------------------------------------------------------
    */

    private function checkOwner(Team $team): Pengguna
    {
        $pengguna = auth()->user();

        abort_unless(
            $pengguna instanceof Pengguna,
            403,
            'Silakan login terlebih dahulu.'
        );

        abort_unless(
            (int) $team->owner_id === (int) $pengguna->id_pengguna,
            403,
            'Hanya owner yang dapat melakukan tindakan ini.'
        );

        return $pengguna;
    }

    /*
    |--------------------------------------------------------------------------
    | Memeriksa akses anggota tim
    |--------------------------------------------------------------------------
    */

    private function checkTeamAccess(
        Team $team,
        $idProyek
    ): Proyek {
        $pengguna = auth()->user();

        abort_unless(
            $pengguna instanceof Pengguna,
            403
        );

        $anggota = $team->members()
            ->where('user_id', $pengguna->id_pengguna)
            ->exists();

        abort_unless(
            (int) $team->owner_id === (int) $pengguna->id_pengguna
                || $anggota,
            403,
            'Kamu tidak memiliki akses ke tim ini.'
        );

        $terhubung = DB::table('project_teams')
            ->where('team_id', $team->id)
            ->where('id_proyek', $idProyek)
            ->exists();

        abort_unless($terhubung, 404);

        return Proyek::findOrFail($idProyek);
    }

    /*
    |--------------------------------------------------------------------------
    | Mengidentifikasi pekerjaan berdasarkan proyek
    |--------------------------------------------------------------------------
    */

    
private function identifikasiTugas(Proyek $proyek): array
{
    $teks = mb_strtolower(
        ($proyek->nama_proyek ?? '') . ' ' .
        ($proyek->deskripsi ?? '')
    );

    /*
    |--------------------------------------------------------------------------
    | TAHAPAN UNIVERSAL UNTUK SEMUA BIDANG AKADEMIK
    |--------------------------------------------------------------------------
    */

    $hasil = [

        [
            'judul' => 'Perencanaan dan Identifikasi Kebutuhan',

            'deskripsi' =>
                'Mengidentifikasi kebutuhan proyek, menentukan tujuan, menyusun tahapan pekerjaan, dan membagi rencana pelaksanaan.',

            'kompetensi' => [
                'perencanaan' => 5,
                'analisis' => 4,
                'kolaborasi' => 4,
                'komunikasi' => 3,
            ],
        ],

        [
            'judul' => 'Riset dan Pengumpulan Informasi',

            'deskripsi' =>
                'Mengumpulkan referensi, data, informasi, dan sumber pendukung yang relevan dengan proyek.',

            'kompetensi' => [
                'riset' => 5,
                'analisis' => 4,
                'memahami_instruksi' => 3,
                'ketelitian' => 4,
            ],
        ],

        [
            'judul' => 'Pelaksanaan Pekerjaan Utama',

            'deskripsi' =>
                'Melaksanakan kegiatan utama proyek berdasarkan tujuan, kebutuhan, dan rencana yang telah disusun.',

            'kompetensi' => [
                'pemecahan_masalah' => 5,
                'mandiri' => 4,
                'adaptasi' => 4,
                'disiplin_deadline' => 4,
            ],
        ],

        [
            'judul' => 'Pengolahan dan Analisis Hasil',

            'deskripsi' =>
                'Mengolah informasi, data, atau hasil pekerjaan serta melakukan analisis untuk memperoleh kesimpulan.',

            'kompetensi' => [
                'analisis' => 5,
                'ketelitian' => 5,
                'pemecahan_masalah' => 4,
            ],
        ],

        [
            'judul' => 'Evaluasi dan Pemeriksaan Hasil',

            'deskripsi' =>
                'Memeriksa hasil pekerjaan, mengidentifikasi kekurangan, dan menyusun perbaikan yang diperlukan.',

            'kompetensi' => [
                'ketelitian' => 5,
                'analisis' => 4,
                'kualitas_pekerjaan' => 5,
                'adaptasi' => 3,
            ],
        ],

        [
            'judul' => 'Dokumentasi dan Penyusunan Laporan',

            'deskripsi' =>
                'Mendokumentasikan proses dan hasil pekerjaan serta menyusun laporan proyek secara sistematis.',

            'kompetensi' => [
                'menulis' => 5,
                'ketelitian' => 4,
                'analisis' => 3,
                'memahami_instruksi' => 3,
            ],
        ],

        [
            'judul' => 'Persiapan dan Presentasi Hasil',

            'deskripsi' =>
                'Mempersiapkan materi dan menyampaikan hasil proyek kepada pihak terkait.',

            'kompetensi' => [
                'presentasi' => 5,
                'komunikasi' => 5,
                'kolaborasi' => 3,
            ],
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | PEKERJAAN TAMBAHAN BERDASARKAN BIDANG PROYEK
    |--------------------------------------------------------------------------
    */

    $aturan = [

        [
            'kata' => [
                'website',
                'aplikasi',
                'sistem',
                'teknologi',
                'digital',
                'pemrograman',
                'software',
            ],

            'judul' => 'Pengembangan Teknologi atau Sistem',

            'deskripsi' =>
                'Mengembangkan dan mengimplementasikan solusi teknologi sesuai kebutuhan proyek.',

            'kompetensi' => [
                'penguasaan_teknologi' => 5,
                'pemecahan_masalah' => 5,
                'ketelitian' => 4,
            ],
        ],

        [
            'kata' => [
                'desain',
                'logo',
                'visual',
                'branding',
                'media pembelajaran',
                'grafis',
            ],

            'judul' => 'Perancangan Desain dan Visual',

            'deskripsi' =>
                'Merancang konsep visual, desain, dan tampilan sesuai kebutuhan proyek.',

            'kompetensi' => [
                'desain' => 5,
                'kreativitas' => 5,
                'ketelitian' => 4,
            ],
        ],

        [
            'kata' => [
                'penelitian',
                'riset',
                'eksperimen',
                'observasi',
                'survei',
            ],

            'judul' => 'Pelaksanaan Penelitian dan Pengumpulan Data',

            'deskripsi' =>
                'Melaksanakan penelitian, observasi, eksperimen, atau survei untuk mendapatkan data yang dibutuhkan.',

            'kompetensi' => [
                'riset' => 5,
                'analisis' => 5,
                'ketelitian' => 4,
            ],
        ],

        [
            'kata' => [
                'keuangan',
                'anggaran',
                'akuntansi',
                'modal',
                'biaya',
            ],

            'judul' => 'Analisis Keuangan dan Anggaran',

            'deskripsi' =>
                'Menganalisis kebutuhan biaya, anggaran, perhitungan keuangan, dan penggunaan sumber daya.',

            'kompetensi' => [
                'analisis' => 5,
                'ketelitian' => 5,
                'perencanaan' => 4,
            ],
        ],

        [
            'kata' => [
                'pendidikan',
                'pembelajaran',
                'kurikulum',
                'pengajaran',
                'pedagogi',
            ],

            'judul' => 'Perancangan Materi dan Evaluasi Pembelajaran',

            'deskripsi' =>
                'Menyusun materi, metode, dan evaluasi pembelajaran sesuai tujuan pendidikan.',

            'kompetensi' => [
                'kreativitas' => 4,
                'menulis' => 4,
                'komunikasi' => 5,
                'analisis' => 4,
            ],
        ],

        [
            'kata' => [
                'hukum',
                'legal',
                'peraturan',
                'undang-undang',
                'kebijakan',
            ],

            'judul' => 'Kajian Hukum dan Analisis Kebijakan',

            'deskripsi' =>
                'Mengkaji peraturan, mengumpulkan dasar hukum, dan menganalisis permasalahan hukum terkait proyek.',

            'kompetensi' => [
                'riset' => 5,
                'analisis' => 5,
                'ketelitian' => 5,
                'menulis' => 4,
            ],
        ],

        [
            'kata' => [
                'kesehatan',
                'medis',
                'keperawatan',
                'farmasi',
                'kesehatan masyarakat',
            ],

            'judul' => 'Kajian dan Analisis Bidang Kesehatan',

            'deskripsi' =>
                'Mengumpulkan informasi dan menganalisis kebutuhan atau permasalahan dalam bidang kesehatan.',

            'kompetensi' => [
                'riset' => 5,
                'analisis' => 5,
                'ketelitian' => 5,
            ],
        ],

        [
            'kata' => [
                'bisnis',
                'usaha',
                'wirausaha',
                'pemasaran',
                'marketing',
                'produk',
            ],

            'judul' => 'Analisis Bisnis dan Pengembangan Produk',

            'deskripsi' =>
                'Menganalisis peluang, kebutuhan pasar, dan strategi pengembangan produk atau usaha.',

            'kompetensi' => [
                'analisis' => 5,
                'kreativitas' => 4,
                'perencanaan' => 5,
                'komunikasi' => 4,
            ],
        ],

        [
            'kata' => [
                'sosial',
                'masyarakat',
                'komunitas',
                'sosiologi',
                'pemberdayaan',
            ],

            'judul' => 'Analisis Sosial dan Kebutuhan Masyarakat',

            'deskripsi' =>
                'Mengidentifikasi permasalahan sosial dan menganalisis kebutuhan masyarakat.',

            'kompetensi' => [
                'riset' => 5,
                'komunikasi' => 5,
                'kolaborasi' => 4,
                'analisis' => 4,
            ],
        ],

    ];

    /*
    |--------------------------------------------------------------------------
    | TAMBAHKAN PEKERJAAN SESUAI KATA KUNCI
    |--------------------------------------------------------------------------
    */

    foreach ($aturan as $item) {

        foreach ($item['kata'] as $kata) {

            if (str_contains($teks, $kata)) {

                $hasil[] = [
                    'judul' => $item['judul'],
                    'deskripsi' => $item['deskripsi'],
                    'kompetensi' => $item['kompetensi'],
                ];

                break;
            }
        }
    }

    return $hasil;
}

    /*
    |--------------------------------------------------------------------------
    | Perhitungan Weighted Scoring
    |--------------------------------------------------------------------------
    */

    private function hitungSkor(
    ProfilPengguna $profil,
    array $kompetensi,
    int $jumlahTugas
): float {

    $totalBobot = array_sum($kompetensi);

    if ($totalBobot <= 0) {
        return 0;
    }

    // 1. Kecocokan kompetensi
    $skorKompetensi = 0;

    foreach ($kompetensi as $nama => $bobot) {
        $nilai = (float) ($profil->{$nama} ?? 3);

        $skorKompetensi +=
            ($nilai / 5) * $bobot;
    }

    $skorKompetensi =
        ($skorKompetensi / $totalBobot) * 100;

    // 2. Ketersediaan waktu
    $skorWaktu =
        ((float) ($profil->waktu_tersedia ?? 3) / 5) * 100;

    // 3. Beban kerja
    $skorBeban =
        (1 - ((float) ($profil->beban_kerja ?? 3) / 5)) * 100;

    // 4. Kualitas pekerjaan
    $skorKualitas =
        ((float) ($profil->kualitas_pekerjaan ?? 3) / 5) * 100;

    // 5. Penalti pemerataan tugas
    $penaltiTugas = min(40, $jumlahTugas * 10);

    $skor =
        ($skorKompetensi * 0.60)
        + ($skorWaktu * 0.15)
        + ($skorBeban * 0.10)
        + ($skorKualitas * 0.15)
        - $penaltiTugas;

    return round(
        min(100, max(0, $skor)),
        2
    );
}

    /*
    |--------------------------------------------------------------------------
    | Menampilkan hasil rekomendasi
    |--------------------------------------------------------------------------
    */

    public function index(Team $team, $idProyek)
    {
        $proyek = $this->checkTeamAccess(
            $team,
            $idProyek
        );

        $rekomendasi = TeamTugas::with([
            'tugas',
            'pengguna',
        ])
            ->where('team_id', $team->id)
            ->where('id_proyek', $proyek->id_proyek)
            ->orderBy('id')
            ->get();

        $totalTugas = $rekomendasi->count();

        $sudahDisetujui = $rekomendasi
            ->where('status_rekomendasi', 'disetujui')
            ->count();

        $menungguPersetujuan = $rekomendasi
            ->where(
                'status_rekomendasi',
                'menunggu_persetujuan'
            )
            ->count();

        $isOwner =
            (int) auth()->user()->id_pengguna
            === (int) $team->owner_id;

        return view('teams.rekomendasi', compact(
            'team',
            'proyek',
            'rekomendasi',
            'totalTugas',
            'sudahDisetujui',
            'menungguPersetujuan',
            'isOwner'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Membuat rekomendasi pembagian tugas
    |--------------------------------------------------------------------------
    */

    public function recommend(Team $team, $idProyek)
    {
        $owner = $this->checkOwner($team);

        $proyek = $this->checkTeamAccess(
            $team,
            $idProyek
        );

        /*
         * Ambil seluruh anggota termasuk owner.
         */

        $idAnggota = $team->members()
            ->pluck('user_id')
            ->map(fn ($id) => (int) $id)
            ->push((int) $owner->id_pengguna)
            ->unique()
            ->values();

        /*
         * Ambil profil kuesioner.
         */

        $profil = ProfilPengguna::whereIn(
            'id_pengguna',
            $idAnggota
        )->get();

        if ($profil->count() !== $idAnggota->count()) {
            return back()->with(
                'error',
                'Ada anggota tim yang belum mengisi kuesioner.'
            );
        }

        $kolom = [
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
        ];

        foreach ($profil as $p) {

            foreach ($kolom as $field) {

                if (
                    !is_numeric($p->{$field})
                    || $p->{$field} < 1
                    || $p->{$field} > 5
                ) {
                    return back()->with(
                        'error',
                        'Data kuesioner anggota belum lengkap atau tidak valid.'
                    );
                }
            }
        }

        /*
         * Identifikasi pekerjaan.
         */

        $daftarTugas = $this->identifikasiTugas($proyek);

        /*
         * Proses pembagian tugas.
         */

        try {

            $hasil = DB::transaction(function () use (
                $team,
                $proyek,
                $owner,
                $profil,
                $daftarTugas
            ) {

                /*
                 * Ambil tugas yang sudah pernah direkomendasikan.
                 * Jangan menghapus atau membuat ulang tugas tersebut.
                 */

                $rekomendasiLama = TeamTugas::with('tugas')
                    ->where('team_id', $team->id)
                    ->where('id_proyek', $proyek->id_proyek)
                    ->get();

                $judulSudahAda = $rekomendasiLama
                    ->pluck('tugas.judul')
                    ->filter()
                    ->values()
                    ->all();

                /*
                 * Hitung jumlah tugas yang sudah dimiliki
                 * setiap anggota, termasuk rekomendasi lama.
                 */

                $jumlahTugasAnggota = [];

                foreach ($profil as $p) {

                    $jumlahTugasAnggota[$p->id_pengguna] =
                        $rekomendasiLama
                            ->where(
                                'id_pengguna',
                                $p->id_pengguna
                            )
                            ->count();
                }

                $jumlahBaru = 0;

                foreach ($daftarTugas as $item) {

                    /*
                     * Lewati tugas yang sudah ada.
                     */

                    if (
                        in_array(
                            $item['judul'],
                            $judulSudahAda,
                            true
                        )
                    ) {
                        continue;
                    }

                   
/*
|--------------------------------------------------------------------------
| HITUNG SKOR SELURUH ANGGOTA
|--------------------------------------------------------------------------
*/

$peringkat = [];

foreach ($profil as $p) {

    $idPengguna = (int) $p->id_pengguna;

    $jumlahTugas = $jumlahTugasAnggota[$idPengguna] ?? 0;

    $skor = $this->hitungSkor(
        $p,
        $item['kompetensi'],
        $jumlahTugas
    );

    $peringkat[] = [
        'id_pengguna' => $idPengguna,
        'skor' => $skor,
        'jumlah_tugas' => $jumlahTugas,
    ];
}

/*
|--------------------------------------------------------------------------
| PRIORITASKAN ANGGOTA DENGAN BEBAN PALING SEDIKIT
|--------------------------------------------------------------------------
*/

// Cari jumlah pekerjaan paling sedikit.
$bebanMinimum = min(
    array_column($peringkat, 'jumlah_tugas')
);

// Hanya anggota dengan beban minimum yang dipertimbangkan.
$kandidat = array_filter(
    $peringkat,
    function ($anggota) use ($bebanMinimum) {
        return $anggota['jumlah_tugas'] === $bebanMinimum;
    }
);

// Urutkan kandidat berdasarkan kompetensi.
usort($kandidat, function ($a, $b) {

    if ($a['skor'] != $b['skor']) {
        return $b['skor'] <=> $a['skor'];
    }

    return $a['id_pengguna'] <=> $b['id_pengguna'];
});

// Pilih anggota terbaik dari kelompok dengan beban minimum.
$terpilih = $kandidat[0];

$idAnggotaTerpilih = (int) $terpilih['id_pengguna'];

                    $idAnggotaTerpilih =
                        (int) $terpilih['id_pengguna'];

                    /*
                     * Buat tugas utama.
                     * Tugas masih dipegang owner sampai disetujui.
                     */

                    $tugas = Tugas::create([
                        'id_pengguna' => $owner->id_pengguna,
                        'id_kategori' => null,
                        'penanggung_jawab' =>
                            'Menunggu persetujuan owner',
                        'judul' => $item['judul'],
                        'deskripsi' => $item['deskripsi'],
                        'deadline' => null,
                        'tingkat_kesulitan' => null,
                        'dampak' => null,
                        'skor_prioritas' => $terpilih['skor'],
                        'status' => 'Belum Mulai',
                    ]);

                    /*
                     * Simpan rekomendasi pembagian.
                     */

                    TeamTugas::create([
                        'team_id' => $team->id,
                        'id_proyek' => $proyek->id_proyek,
                        'id_tugas' => $tugas->id_tugas,
                        'id_pengguna' => $idAnggotaTerpilih,
                        'skor_kecocokan' => $terpilih['skor'],
                        'status_rekomendasi' =>
                            'menunggu_persetujuan',
                    ]);

                    /*
                     * Tambahkan jumlah tugas anggota.
                     */

                    $jumlahTugasAnggota[$idAnggotaTerpilih]++;

                    $judulSudahAda[] = $item['judul'];

                    $jumlahBaru++;
                }

                return [
                    'jumlah_baru' => $jumlahBaru,
                    'jumlah_total' => count($judulSudahAda),
                ];
            });

            if ($hasil['jumlah_baru'] === 0) {

                return redirect()
                    ->route('teams.rekomendasi.index', [
                        $team->id,
                        $proyek->id_proyek,
                    ])
                    ->with(
                        'info',
                        'Semua rekomendasi pekerjaan sudah tersedia. Tidak ada tugas duplikat yang dibuat.'
                    );
            }

            return redirect()
                ->route('teams.rekomendasi.index', [
                    $team->id,
                    $proyek->id_proyek,
                ])
                ->with(
                    'success',
                    $hasil['jumlah_baru']
                    . ' rekomendasi pekerjaan baru berhasil dibuat. '
                    . 'Total pekerjaan: '
                    . $hasil['jumlah_total']
                );

        } catch (\Throwable $e) {

            report($e);

            return back()->with(
                'error',
                'Pembagian tugas gagal. Periksa log Laravel untuk detailnya.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Persetujuan pembagian tugas oleh owner
    |--------------------------------------------------------------------------
    */

    public function approve(Team $team, $idProyek)
    {
        $owner = $this->checkOwner($team);

        $proyek = $this->checkTeamAccess(
            $team,
            $idProyek
        );

        try {

            $jumlahDisetujui = DB::transaction(function () use (
                $team,
                $proyek
            ) {

                $rekomendasi = TeamTugas::where(
                    'team_id',
                    $team->id
                )
                    ->where(
                        'id_proyek',
                        $proyek->id_proyek
                    )
                    ->where(
                        'status_rekomendasi',
                        'menunggu_persetujuan'
                    )
                    ->lockForUpdate()
                    ->get();

                if ($rekomendasi->isEmpty()) {
                    return 0;
                }

                foreach ($rekomendasi as $item) {

                    $anggota = Pengguna::where(
                        'id_pengguna',
                        $item->id_pengguna
                    )->firstOrFail();

                    $tugas = Tugas::findOrFail(
                        $item->id_tugas
                    );

                    /*
                     * Pindahkan tugas ke anggota terpilih.
                     */

                    $tugas->update([
                        'id_pengguna' => $anggota->id_pengguna,
                        'penanggung_jawab' =>
                            $anggota->nama ?? $anggota->email,
                    ]);

                    /*
                     * Tandai rekomendasi sebagai disetujui.
                     */

                    $item->update([
                        'status_rekomendasi' => 'disetujui',
                    ]);
                }

                return $rekomendasi->count();
            });

            if ($jumlahDisetujui === 0) {

                return back()->with(
                    'info',
                    'Tidak ada rekomendasi baru yang menunggu persetujuan.'
                );
            }

            return redirect()
                ->route('teams.rekomendasi.index', [
                    $team->id,
                    $proyek->id_proyek,
                ])
                ->with(
                    'success',
                    $jumlahDisetujui
                    . ' tugas berhasil disetujui dan dibagikan kepada anggota.'
                );

        } catch (\Throwable $e) {

            report($e);

            return back()->with(
                'error',
                'Persetujuan gagal. Periksa log Laravel.'
            );
        }
    }
}
