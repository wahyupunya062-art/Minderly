<?php

namespace App\Http\Controllers;

use App\Models\ProfilPengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KuesionerController extends Controller
{
    private function pertanyaan(): array
    {
        return [
            'A. Kemampuan Kognitif' => [
                'analisis' =>
                    'Seberapa baik kemampuanmu dalam menganalisis masalah dan informasi?',

                'pemecahan_masalah' =>
                    'Seberapa baik kemampuanmu dalam menemukan solusi ketika menghadapi masalah?',

                'memahami_instruksi' =>
                    'Seberapa baik kemampuanmu dalam memahami instruksi atau mempelajari materi baru?',

                'riset' =>
                    'Seberapa baik kemampuanmu dalam mencari informasi dan melakukan riset?',
            ],
  
            'B. Kemampuan Pelaksanaan' => [
                'menulis' =>
                    'Seberapa baik kemampuanmu dalam menyusun tulisan, laporan, atau dokumentasi?',

                'desain' =>
                    'Seberapa baik kemampuanmu dalam membuat desain, visualisasi, atau karya visual?',

                'kreativitas' =>
                    'Seberapa baik kemampuanmu dalam menghasilkan ide dan solusi kreatif?',

                'penguasaan_teknologi' =>
                    'Seberapa baik kemampuanmu dalam menggunakan alat atau teknologi yang kamu kuasai?',

                'ketelitian' =>
                    'Seberapa teliti kamu dalam memeriksa hasil pekerjaan dan menemukan kesalahan?',
            ],

            'C. Kemampuan Sosial dan Kolaborasi' => [
                'komunikasi' =>
                    'Seberapa baik kemampuanmu dalam berkomunikasi dan menyampaikan informasi?',

                'presentasi' =>
                    'Seberapa baik kemampuanmu dalam menyampaikan ide dan melakukan presentasi?',

                'kolaborasi' =>
                    'Seberapa nyaman kamu bekerja sama dan berdiskusi dengan anggota kelompok?',

                'kepemimpinan' =>
                    'Seberapa mampu kamu mengoordinasikan atau memimpin pekerjaan kelompok?',
            ],

            'D. Manajemen dan Tanggung Jawab' => [
                'perencanaan' =>
                    'Seberapa baik kemampuanmu dalam menyusun rencana kerja dan mengatur jadwal?',

                'disiplin_deadline' =>
                    'Seberapa konsisten kamu menyelesaikan pekerjaan sesuai tenggat waktu?',

                'mandiri' =>
                    'Seberapa mampu kamu menyelesaikan pekerjaan secara mandiri tanpa banyak arahan?',

                'prioritas' =>
                    'Seberapa baik kemampuanmu menentukan prioritas ketika memiliki beberapa pekerjaan?',
            ],

            'E. Adaptasi dan Kapasitas' => [
                'adaptasi' =>
                    'Seberapa mampu kamu menyesuaikan diri ketika menghadapi perubahan atau mempelajari keterampilan baru?',

                'waktu_tersedia' =>
                    'Seberapa banyak waktu yang bisa kamu sediakan untuk mengerjakan proyek kelompok saat ini?',

                'beban_kerja' =>
                    'Seberapa besar beban tugas dan kegiatan lain yang sedang kamu miliki?',

                'kualitas_pekerjaan' =>
                    'Seberapa mampu kamu mempertahankan kualitas pekerjaan ketika menghadapi beberapa tanggung jawab?',
            ],
        ];
    }

    public function create()
    {
        $pengguna = Auth::user();

        $profil = ProfilPengguna::where(
            'id_pengguna',
            $pengguna->id_pengguna
        )->first();

       $pertanyaan = $this->pertanyaan();

$jumlahPertanyaan = collect($pertanyaan)
    ->sum(fn ($kelompok) => count($kelompok));

return view('Auth.kuesioner', [
    'pertanyaan' => $pertanyaan,
    'profil' => $profil,
    'jumlahPertanyaan' => $jumlahPertanyaan,
]);
    }

    public function store(Request $request)
    {
        $aturan = [];

        foreach ($this->pertanyaan() as $kelompok) {
            foreach (array_keys($kelompok) as $field) {
                $aturan[$field] = [
                    'required',
                    'integer',
                    'between:1,5',
                ];
            }
        }

        $data = $request->validate($aturan, [
            'required' => 'Semua pertanyaan wajib dijawab.',
            'integer' => 'Pilih rating yang tersedia.',
            'between' => 'Rating harus antara 1 sampai 5.',
        ]);

        ProfilPengguna::updateOrCreate(
            [
                'id_pengguna' => Auth::user()->id_pengguna,
            ],
            $data
        );

        return redirect()
            ->route('dashboard')
            ->with(
                'success',
                'Profil kompetensi berhasil diperbarui!'
            );
    }
}
