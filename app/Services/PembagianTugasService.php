<?php

namespace App\Services;

use App\Models\ProfilPengguna;
use Illuminate\Support\Collection;

class PembagianTugasService
{
    /**
     * Menghasilkan rekomendasi anggota untuk setiap pekerjaan.
     */
    public function rekomendasikan(
        array $pekerjaan,
        Collection $anggota
    ): array {

        $idPengguna = $anggota
            ->pluck('user_id')
            ->unique()
            ->values();

        // Ambil profil seluruh anggota sekaligus.
        $profilAnggota = ProfilPengguna::whereIn(
            'id_pengguna',
            $idPengguna
        )->get()->keyBy('id_pengguna');

        $jumlahTugas = [];
        $hasil = [];

        foreach ($anggota as $member) {
            $jumlahTugas[$member->user_id] = 0;
        }

        foreach ($pekerjaan as $item) {

            $kandidat = [];

            foreach ($anggota as $member) {

                $profil = $profilAnggota->get($member->user_id);

                // Anggota yang belum mengisi kuesioner
                // tidak dimasukkan ke rekomendasi.
                if (!$profil) {
                    continue;
                }

                $skorKemampuan = $this->hitungKemampuan(
                    $profil,
                    $item['kompetensi']
                );

                $waktu = $this->nilaiRating(
                    $profil->waktu_tersedia
                );

                $beban = $this->nilaiRating(
                    $profil->beban_kerja
                );

                $skorWaktu = $waktu * 20;

                // Beban kerja tinggi menghasilkan skor kapasitas rendah.
                $skorBeban = (6 - $beban) * 20;

                // Skor akhir.
                $skorAkhir =
                    ($skorKemampuan * 0.80) +
                    ($skorWaktu * 0.10) +
                    ($skorBeban * 0.10);

                // Penalti ringan untuk mencegah semua tugas
                // diberikan kepada satu anggota.
                $penaltiPembagian =
                    $jumlahTugas[$member->user_id] * 8;

                $nama = $member->pengguna->nama
                    ?? $member->pengguna->name
                    ?? $member->pengguna->email
                    ?? 'Anggota';

                $kandidat[] = [
                    'id_pengguna' => $member->user_id,
                    'nama' => $nama,
                    'skor_kemampuan' => round($skorKemampuan, 2),
                    'skor_waktu' => round($skorWaktu, 2),
                    'skor_beban' => round($skorBeban, 2),
                    'skor_kecocokan' => round($skorAkhir, 2),
                    'skor_pemilihan' => round(
                        $skorAkhir - $penaltiPembagian,
                        2
                    ),
                    'jumlah_tugas' => $jumlahTugas[$member->user_id],
                ];
            }

            // Urutkan kandidat dari skor pemilihan tertinggi.
            usort($kandidat, function ($a, $b) {
                return $b['skor_pemilihan']
                    <=> $a['skor_pemilihan'];
            });

            $terpilih = $kandidat[0] ?? null;

            if ($terpilih) {
                $jumlahTugas[$terpilih['id_pengguna']]++;
            }

            $hasil[] = [
                'judul' => $item['judul'],
                'deskripsi' => $item['deskripsi'],
                'kompetensi' => $item['kompetensi'],
                'rekomendasi' => $terpilih,
                'kandidat' => $kandidat,
            ];
        }

        return $hasil;
    }

    /**
     * Menghitung kecocokan kompetensi.
     */
    private function hitungKemampuan(
        ProfilPengguna $profil,
        array $kompetensi
    ): float {

        $totalNilai = 0;
        $totalBobot = 0;

        foreach ($kompetensi as $field => $bobot) {

            $nilai = $this->nilaiRating(
                $profil->{$field}
            );

            $totalNilai += $nilai * $bobot;
            $totalBobot += $bobot;
        }

        if ($totalBobot === 0) {
            return 0;
        }

        return ($totalNilai / $totalBobot) * 20;
    }

    /**
     * Rating kosong menggunakan nilai netral 3.
     */
    private function nilaiRating($nilai): int
    {
        if ($nilai === null) {
            return 3;
        }

        return max(1, min(5, (int) $nilai));
    }
}
