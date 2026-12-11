<?php

namespace App\Services;

class AnalisisPekerjaanService
{
    /**
     * Aturan identifikasi pekerjaan berdasarkan kata kunci.
     */
    private array $aturanPekerjaan = [

        [
            'judul' => 'Riset dan Pengumpulan Informasi',
            'deskripsi' => 'Mengumpulkan informasi, mencari referensi, dan melakukan riset.',
            'kata_kunci' => [
                'riset', 'penelitian', 'mencari informasi',
                'referensi', 'studi literatur', 'survei',
                'riset pasar', 'observasi', 'wawancara',
                'mengumpulkan data',
            ],
            'kompetensi' => [
                'riset' => 5,
                'analisis' => 4,
                'memahami_instruksi' => 3,
                'ketelitian' => 3,
            ],
        ],

        [
            'judul' => 'Analisis Data dan Pemecahan Masalah',
            'deskripsi' => 'Menganalisis data dan mencari solusi terhadap permasalahan.',
            'kata_kunci' => [
                'analisis', 'menganalisis', 'menghitung',
                'perhitungan', 'data', 'statistik',
                'pemecahan masalah', 'evaluasi',
                'keuntungan', 'modal', 'anggaran',
                'biaya', 'keuangan',
            ],
            'kompetensi' => [
                'analisis' => 5,
                'pemecahan_masalah' => 5,
                'ketelitian' => 4,
                'riset' => 3,
            ],
        ],

        [
            'judul' => 'Penulisan dan Penyusunan Dokumen',
            'deskripsi' => 'Menyusun dokumen, laporan, proposal, atau materi tertulis.',
            'kata_kunci' => [
                'menulis', 'proposal', 'laporan',
                'makalah', 'artikel', 'dokumentasi',
                'menyusun dokumen', 'esai',
                'paper', 'karya tulis',
            ],
            'kompetensi' => [
                'menulis' => 5,
                'riset' => 3,
                'ketelitian' => 4,
                'memahami_instruksi' => 3,
            ],
        ],

        [
            'judul' => 'Desain dan Pengembangan Kreatif',
            'deskripsi' => 'Membuat desain visual, identitas merek, atau karya kreatif.',
            'kata_kunci' => [
                'desain', 'design', 'logo',
                'merek', 'branding', 'kreatif',
                'poster', 'ilustrasi', 'visual',
                'kemasan', 'rancangan merek',
            ],
            'kompetensi' => [
                'kreativitas' => 5,
                'penguasaan_teknologi' => 3,
                'ketelitian' => 4,
                'memahami_instruksi' => 3,
            ],
        ],

        [
            'judul' => 'Perencanaan dan Strategi',
            'deskripsi' => 'Menyusun strategi, rencana kerja, dan langkah pelaksanaan.',
            'kata_kunci' => [
                'perencanaan', 'rencana', 'strategi',
                'mengatur', 'jadwal', 'promosi',
                'pemasaran', 'manajemen',
                'pengembangan bisnis', 'target',
            ],
            'kompetensi' => [
                'perencanaan' => 5,
                'prioritas' => 4,
                'komunikasi' => 3,
                'kepemimpinan' => 3,
            ],
        ],

        [
            'judul' => 'Pengembangan Teknologi',
            'deskripsi' => 'Membuat, mengembangkan, atau mengimplementasikan teknologi.',
            'kata_kunci' => [
                'program', 'programming', 'aplikasi',
                'website', 'web', 'sistem',
                'coding', 'robot', 'robotika',
                'teknologi', 'software', 'database',
                'perangkat lunak', 'prototipe',
                'prototype', 'pemrograman',
            ],
            'kompetensi' => [
                'penguasaan_teknologi' => 5,
                'pemecahan_masalah' => 4,
                'analisis' => 4,
                'ketelitian' => 3,
            ],
        ],

        [
            'judul' => 'Presentasi dan Komunikasi',
            'deskripsi' => 'Mempersiapkan dan menyampaikan hasil pekerjaan kepada orang lain.',
            'kata_kunci' => [
                'presentasi', 'memaparkan',
                'menyampaikan', 'seminar',
                'diskusi', 'pitching',
                'berbicara di depan',
            ],
            'kompetensi' => [
                'presentasi' => 5,
                'komunikasi' => 5,
                'memahami_instruksi' => 3,
            ],
        ],

        [
            'judul' => 'Koordinasi dan Kolaborasi',
            'deskripsi' => 'Mengatur komunikasi dan koordinasi antaranggota.',
            'kata_kunci' => [
                'koordinasi', 'kolaborasi',
                'kerja sama', 'bekerja sama',
                'mengorganisasi', 'membagi pekerjaan',
                'mengelola tim',
            ],
            'kompetensi' => [
                'kolaborasi' => 5,
                'komunikasi' => 4,
                'kepemimpinan' => 4,
                'perencanaan' => 3,
            ],
        ],

        [
            'judul' => 'Pengujian dan Evaluasi',
            'deskripsi' => 'Memeriksa hasil pekerjaan dan menemukan kekurangan.',
            'kata_kunci' => [
                'pengujian', 'uji coba',
                'testing', 'memeriksa',
                'validasi', 'mengevaluasi',
                'memastikan kualitas',
                'menemukan kesalahan',
            ],
            'kompetensi' => [
                'ketelitian' => 5,
                'analisis' => 4,
                'pemecahan_masalah' => 3,
            ],
        ],
    ];

    /**
     * Menganalisis nama dan deskripsi tim.
     */
    public function analisis(
        string $namaTim,
        ?string $deskripsiTim = null
    ): array {

        $teks = mb_strtolower(
            $namaTim . ' ' . ($deskripsiTim ?? ''),
            'UTF-8'
        );

        $hasil = [];

        foreach ($this->aturanPekerjaan as $aturan) {

            $kataDitemukan = [];

            foreach ($aturan['kata_kunci'] as $kata) {

                $kataNormal = mb_strtolower($kata, 'UTF-8');

                if (mb_strpos($teks, $kataNormal) !== false) {
                    $kataDitemukan[] = $kata;
                }
            }

            // Jika tidak ada kata kunci yang cocok,
            // pekerjaan ini tidak dimasukkan.
            if (empty($kataDitemukan)) {
                continue;
            }

            $hasil[] = [
                'judul' => $aturan['judul'],
                'deskripsi' => $aturan['deskripsi'],
                'kompetensi' => $aturan['kompetensi'],
                'kata_ditemukan' => array_values(
                    array_unique($kataDitemukan)
                ),
            ];
        }

        // Jika tidak ada pekerjaan yang dikenali.
        if (empty($hasil)) {

            $hasil[] = [
                'judul' => 'Analisis Kebutuhan dan Perencanaan Proyek',
                'deskripsi' => 'Mengidentifikasi kebutuhan proyek dan menyusun rencana pelaksanaan.',
                'kompetensi' => [
                    'analisis' => 4,
                    'perencanaan' => 5,
                    'memahami_instruksi' => 4,
                    'kolaborasi' => 3,
                ],
                'kata_ditemukan' => [],
            ];
        }

        return $hasil;
    }
}
