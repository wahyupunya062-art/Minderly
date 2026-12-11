
@extends('layouts.app')

@section('content')

<div class="mx-auto max-w-6xl space-y-6">

    {{-- HEADER --}}
    <div>
        <a href="{{ route('proyek.show', $proyek->id_proyek) }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-800">
            ← Kembali ke Detail Proyek
        </a>

        <div class="mt-4 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Pembagian Tugas Proyek
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    {{ $proyek->nama_proyek }}
                </p>

                <p class="mt-1 text-xs text-gray-400">
                    Tim: {{ $team->name }}
                </p>
            </div>

            <span class="inline-flex w-fit rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">
                {{ $totalTugas }} Tugas
            </span>

        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- INFORMASI PROYEK --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-bold text-gray-800">
            Informasi Proyek
        </h2>

        <div class="mt-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                Nama Proyek
            </p>

            <p class="mt-1 font-semibold text-gray-800">
                {{ $proyek->nama_proyek }}
            </p>
        </div>

        <div class="mt-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                Deskripsi Proyek
            </p>

            <p class="mt-2 whitespace-pre-line text-sm leading-7 text-gray-600">
                {{ $proyek->deskripsi ?: 'Belum ada deskripsi proyek.' }}
            </p>
        </div>

    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">
                Total Tugas
            </p>

            <p class="mt-2 text-3xl font-bold text-gray-800">
                {{ $totalTugas }}
            </p>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">
                Sudah Disetujui
            </p>

            <p class="mt-2 text-3xl font-bold text-green-600">
                {{ $sudahDisetujui }}
            </p>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">
                Menunggu Persetujuan
            </p>

            <p class="mt-2 text-3xl font-bold text-orange-500">
                {{ $totalTugas - $sudahDisetujui }}
            </p>
        </div>

    </div>

    {{-- HASIL REKOMENDASI --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="border-b border-gray-100 p-6">

            <h2 class="text-lg font-bold text-gray-800">
                Hasil Analisis Pembagian Tugas
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Rekomendasi anggota berdasarkan kompetensi dan kapasitas kerja.
            </p>

        </div>

        <div class="divide-y divide-gray-100">

            @forelse ($rekomendasi as $item)

                <div class="p-6">

                    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-start">

                        {{-- INFORMASI TUGAS --}}
                        <div class="min-w-0 flex-1">

                            <h3 class="font-bold text-gray-800">
                                {{ $loop->iteration }}.
                                {{ $item->tugas->judul ?? 'Tugas tidak ditemukan' }}
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-gray-600">
                                {{ $item->tugas->deskripsi ?? '-' }}
                            </p>

                            <div class="mt-4 rounded-xl bg-blue-50 p-4">

                                <p class="text-xs font-semibold uppercase text-gray-500">
                                    Anggota yang Direkomendasikan
                                </p>

                                <p class="mt-2 font-semibold text-blue-700">
                                    {{ $item->pengguna->nama ?? $item->pengguna->name ?? $item->pengguna->email ?? 'Anggota' }}
                                </p>

                            </div>

                        </div>

                        {{-- SKOR DAN STATUS --}}
                        <div class="shrink-0 sm:min-w-40">

                            <p class="text-xs font-semibold text-gray-500">
                                Skor Kecocokan
                            </p>

                            <p class="mt-1 text-2xl font-bold text-blue-600">
                                {{ number_format((float) $item->skor_kecocokan, 2) }}%
                            </p>

                            @if ($item->status_rekomendasi === 'disetujui')

                                <span class="mt-2 inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                    Disetujui
                                </span>

                            @else

                                <span class="mt-2 inline-flex rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-700">
                                    Menunggu Persetujuan
                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div class="p-12 text-center">

                    <div class="text-4xl text-gray-300">
                        <i class="fas fa-clipboard-list"></i>
                    </div>

                    <h3 class="mt-3 font-bold text-gray-700">
                        Belum Ada Rekomendasi
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Jalankan analisis kompetensi dari halaman detail proyek terlebih dahulu.
                    </p>

                    <a href="{{ route('proyek.show', $proyek->id_proyek) }}"
                       class="mt-5 inline-flex rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">

                        Kembali ke Proyek

                    </a>

                </div>

            @endforelse

        </div>

        {{-- PERSETUJUAN OWNER --}}
        @if (
            $totalTugas > 0
            && $sudahDisetujui < $totalTugas
            && (int) auth()->user()->id_pengguna === (int) $team->owner_id
        )

            <div class="border-t border-gray-100 bg-gray-50 p-6">

                <h3 class="font-bold text-gray-800">
                    Persetujuan Pembagian Tugas
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Periksa hasil rekomendasi sebelum membagikan tugas kepada anggota.
                </p>

                <form
                    action="{{ route('teams.rekomendasi.approve', [
                        'team' => $team->id,
                        'idProyek' => $proyek->id_proyek
                    ]) }}"
                    method="POST"
                    class="mt-5"
                    onsubmit="return confirm('Apakah kamu yakin menyetujui dan membagikan tugas ini kepada anggota?')">

                    @csrf

                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700">

                        <i class="fas fa-check-circle"></i>

                        Setujui dan Bagikan Semua Tugas

                    </button>

                </form>

                <p class="mt-3 text-xs text-gray-500">
                    Setelah disetujui, tugas akan diberikan kepada anggota yang direkomendasikan.
                </p>

            </div>

        @endif

    </div>

</div>

@endsection
