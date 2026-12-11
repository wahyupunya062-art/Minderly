@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <a href="{{ route('proyek.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-800">
            ← Kembali ke Daftar Proyek
        </a>

        <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    {{ $proyek->nama_proyek }}
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Detail dan pengelolaan proyek Minderly.
                </p>
            </div>

            <span class="inline-flex w-fit rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">
                Proyek Aktif
            </span>

        </div>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Informasi Proyek --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-bold text-gray-800">
            Informasi Proyek
        </h2>

        <div class="mt-5 space-y-4">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                    Nama Proyek
                </p>

                <p class="mt-1 font-semibold text-gray-800">
                    {{ $proyek->nama_proyek }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                    Deskripsi
                </p>

                <p class="mt-1 text-sm leading-6 text-gray-600">
                    {{ $proyek->deskripsi ?: 'Belum ada deskripsi proyek.' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                    Dibuat Oleh
                </p>

                <p class="mt-1 text-sm text-gray-700">
                    {{ $proyek->pembuat->nama ?? $proyek->pembuat->name ?? 'Pengguna' }}
                </p>
            </div>

        </div>
    </div>

    {{-- Tim Proyek --}}
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">

        <div class="border-b border-gray-100 p-6">
            <h2 class="text-lg font-bold text-gray-800">
                Tim Proyek
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Tim dan anggota yang terlibat dalam proyek ini.
            </p>
        </div>

        <div class="space-y-6 p-6">

            @forelse ($proyek->teams as $team)

                <div class="rounded-xl border border-gray-100 p-5">

                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <h3 class="font-bold text-gray-800">
                                {{ $team->name }}
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $team->description ?: 'Belum ada deskripsi tim.' }}
                            </p>
                        </div>

                        <a href="{{ route('teams.show', $team->id) }}"
                           class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                            Lihat Tim →
                        </a>

                    </div>

                    <div class="mt-5 border-t border-gray-100 pt-4">

                        <h4 class="mb-3 text-sm font-semibold text-gray-700">
                            Anggota Tim
                        </h4>

                        <div class="space-y-3">

                            {{-- Pemilik Tim --}}
                            <div class="flex items-center gap-3 rounded-lg bg-blue-50 p-3">

                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-200 font-bold text-blue-800">
                                    {{ strtoupper(substr($team->owner->nama ?? $team->owner->name ?? 'U', 0, 2)) }}
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-gray-800">
                                        {{ $team->owner->nama ?? $team->owner->name ?? 'Pemilik Tim' }}
                                    </p>

                                    <p class="text-xs text-blue-700">
                                        Pemilik Tim
                                    </p>
                                </div>

                            </div>

                            {{-- Anggota --}}
                            @forelse ($team->members as $member)

                                <div class="flex items-center gap-3 rounded-lg bg-gray-50 p-3">

                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-200 font-bold text-gray-700">
                                        {{ strtoupper(substr($member->pengguna->nama ?? $member->pengguna->name ?? 'U', 0, 2)) }}
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-gray-800">
                                            {{ $member->pengguna->nama ?? $member->pengguna->name ?? 'Anggota Tim' }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            {{ ucfirst($member->role ?? 'member') }}
                                        </p>
                                    </div>

                                </div>

                            @empty

                                <p class="text-sm text-gray-400">
                                    Belum ada anggota lain di tim ini.
                                </p>

                            @endforelse

                        </div>
                    </div>

                </div>

            @empty

                <div class="py-8 text-center text-sm text-gray-500">
                    Belum ada tim yang terhubung dengan proyek ini.
                </div>

            @endforelse

        </div>
    </div>

    
{{-- PEMBAGIAN TUGAS OTOMATIS --}}
<div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

    <div class="border-b border-blue-100 bg-blue-50 p-6">
        <h2 class="text-lg font-bold text-gray-800">
            Pembagian Tugas Otomatis
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Analisis kompetensi anggota dan rekomendasi pembagian pekerjaan proyek.
        </p>
    </div>

    <div class="space-y-4 p-6">

        @forelse ($proyek->teams as $team)

            <div class="rounded-xl border border-gray-200 p-5">

                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                    <div>
                        <h3 class="font-bold text-gray-800">
                            {{ $team->name }}
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ $team->members->count() + 1 }} anggota tim
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">

                        {{-- ANALISIS KOMPETENSI --}}
                        @if (
                            (int) auth()->user()->id_pengguna
                            === (int) $team->owner_id
                        )

                            <form
                                action="{{ route('teams.rekomendasi.generate', [
                                    $team->id,
                                    $proyek->id_proyek
                                ]) }}"
                                method="POST"
                                onsubmit="return confirm('Mulai analisis kompetensi dan pembagian tugas?')"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700"
                                >
                                    Analisis dan Bagi Tugas
                                </button>

                            </form>

                        @endif

                        {{-- LIHAT HASIL REKOMENDASI --}}
                        <a
                            href="{{ route('teams.rekomendasi.index', [
                                $team->id,
                                $proyek->id_proyek
                            ]) }}"
                            class="rounded-xl border border-blue-200 bg-blue-50 px-5 py-3 text-sm font-semibold text-blue-700 hover:bg-blue-100"
                        >
                            Lihat Pembagian Tugas
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="py-8 text-center">

                <h3 class="font-semibold text-gray-700">
                    Belum Ada Tim
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Hubungkan tim dengan proyek terlebih dahulu.
                </p>

            </div>

        @endforelse

    </div>

</div>

@endsection
