@extends('layouts.app')

@section('content')

@php
    $idPenggunaLogin = auth()->user()->id_pengguna;
    $selectedTeam = $selectedTeam ?? null;
@endphp

<div class="mb-5">

    @if($selectedTeam)
        <a href="{{ route('teams.show', $selectedTeam->id) }}"
           class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            ← Kembali ke Detail Tim
        </a>
    @else
        <a href="{{ route('teams.index') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            ← Kembali ke Kolaborasi Tim
        </a>
    @endif

</div>

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Manajemen Proyek
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                @if($selectedTeam)
                    Kelola proyek dan koordinasikan pekerjaan tim {{ $selectedTeam->name }}.
                @else
                    Buat proyek dan koordinasikan pekerjaan bersama tim.
                @endif
            </p>
        </div>

        <a href="#form-proyek"
           class="inline-flex items-center justify-center rounded-xl bg-[#064B87] px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">
            + Buat Proyek Baru
        </a>

    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">
                Total Proyek
            </p>

            <p class="mt-3 text-3xl font-bold text-gray-800">
                {{ $proyek->count() }}
            </p>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">
                Tim Terlibat
            </p>

            <p class="mt-3 text-3xl font-bold text-gray-800">
                @if($selectedTeam)
                    1
                @else
                    {{ $proyek->flatMap(fn($item) => $item->teams)->unique('id')->count() }}
                @endif
            </p>
        </div>

    </div>

    {{-- INFORMASI TIM OTOMATIS --}}
    @if($selectedTeam)

        <div class="rounded-2xl border border-blue-100 bg-blue-50 p-5">

            <p class="text-sm font-medium text-blue-700">
                Tim yang sedang dikelola
            </p>

            <h2 class="mt-2 text-xl font-bold text-gray-800">
                {{ $selectedTeam->name }}
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                {{ $selectedTeam->members->count() + 1 }} anggota tim
            </p>

        </div>

    @endif

    {{-- FORM BUAT PROYEK --}}
    <section id="form-proyek"
             class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-bold text-gray-800">
            Buat Proyek Baru
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Masukkan nama dan deskripsi proyek untuk memulai pekerjaan.
        </p>

        @if(!$selectedTeam && $teams->isEmpty())

            <div class="mt-5 rounded-xl border border-yellow-200 bg-yellow-50 p-4 text-sm text-yellow-800">

                Kamu belum memiliki tim. Buat atau bergabung dengan tim terlebih dahulu.

                <a href="{{ route('teams.index') }}"
                   class="ml-1 font-semibold underline">
                    Buka Kolaborasi Tim
                </a>

            </div>

        @else

            <form action="{{ route('proyek.store') }}"
                  method="POST"
                  class="mt-5 space-y-5">

                @csrf

                {{-- PILIH TIM JIKA DARI MENU UMUM --}}
                @if($selectedTeam)

                    <input type="hidden"
                           name="team_id"
                           value="{{ $selectedTeam->id }}">

                @else

                    <div>

                        <label for="team_id"
                               class="mb-2 block text-sm font-semibold text-gray-700">
                            Pilih Tim
                        </label>

                        <select name="team_id"
                                id="team_id"
                                required
                                class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                            <option value="">
                                -- Pilih Tim --
                            </option>

                            @foreach($teams as $team)

                                <option value="{{ $team->id }}"
                                    {{ old('team_id') == $team->id ? 'selected' : '' }}>

                                    {{ $team->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                @endif

                {{-- NAMA PROYEK --}}
                <div>

                    <label for="nama_proyek"
                           class="mb-2 block text-sm font-semibold text-gray-700">
                        Nama Proyek
                    </label>

                    <input type="text"
                           name="nama_proyek"
                           id="nama_proyek"
                           value="{{ old('nama_proyek') }}"
                           maxlength="255"
                           required
                           placeholder="Contoh: Simulasi Perencanaan Bisnis dan Prototipe Produk"
                           class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                </div>

                {{-- DESKRIPSI --}}
                <div>

                    <label for="deskripsi"
                           class="mb-2 block text-sm font-semibold text-gray-700">
                        Deskripsi Proyek
                    </label>

                    <textarea name="deskripsi"
                              id="deskripsi"
                              rows="5"
                              required
                              placeholder="Jelaskan tujuan, tahapan pekerjaan, kemampuan yang dibutuhkan, dan hasil akhir proyek..."
                              class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('deskripsi') }}</textarea>

                    <p class="mt-2 text-xs text-gray-500">
                        Deskripsi akan digunakan sebagai dasar analisis kebutuhan kompetensi dan rekomendasi pembagian tugas.
                    </p>

                </div>

                {{-- TOMBOL SIMPAN --}}
                <div class="flex justify-end">

                    <button type="submit"
                            class="rounded-xl bg-[#064B87] px-6 py-3 text-sm font-semibold text-white hover:bg-blue-800">
                        + Simpan Proyek
                    </button>

                </div>

            </form>

        @endif

    </section>

    {{-- DAFTAR PROYEK --}}
    <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="border-b border-gray-100 p-6">

            <h2 class="text-lg font-bold text-gray-800">
                Daftar Proyek
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                @if($selectedTeam)
                    Daftar proyek yang terhubung dengan tim {{ $selectedTeam->name }}.
                @else
                    Proyek yang dibuat atau dikerjakan bersama tim kamu.
                @endif
            </p>

        </div>

        <div class="space-y-4 p-6">

            @forelse($proyek as $item)

                <div class="rounded-xl border border-gray-100 p-5 transition hover:border-blue-200 hover:shadow-sm">

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                        <div class="min-w-0 flex-1">

                            <h3 class="text-lg font-bold text-gray-800">
                                {{ $item->nama_proyek }}
                            </h3>

                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-600">
                                {{ $item->deskripsi ?: 'Belum ada deskripsi proyek.' }}
                            </p>

                            <div class="mt-3 flex flex-wrap gap-2">

                                @forelse($item->teams as $projectTeam)

                                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                        {{ $projectTeam->name }}
                                    </span>

                                @empty

                                    <span class="text-xs text-gray-400">
                                        Belum terhubung dengan tim
                                    </span>

                                @endforelse

                            </div>

                        </div>

                        <a href="{{ route('proyek.show', $item->id_proyek) }}"
                           class="inline-flex shrink-0 items-center justify-center rounded-xl bg-[#064B87] px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">

                            Lihat Proyek →

                        </a>

                    </div>

                </div>

            @empty

                <div class="py-12 text-center">

                    <div class="text-4xl text-gray-300">
                        <i class="fas fa-folder-open"></i>
                    </div>

                    <h3 class="mt-3 font-bold text-gray-800">
                        Belum Ada Proyek
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Gunakan formulir di atas untuk membuat proyek pertama.
                    </p>

                </div>

            @endforelse

        </div>

    </section>

</div>

@endsection
