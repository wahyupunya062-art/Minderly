
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    {{-- HEADER --}}
    <div>
        <a href="{{ $selectedTeam
                ? route('teams.show', $selectedTeam->id)
                : route('proyek.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-800">
            ← {{ $selectedTeam ? 'Kembali ke Detail Tim' : 'Kembali ke Proyek' }}
        </a>

        <h1 class="mt-4 text-2xl font-bold text-gray-800">
            Buat Proyek Baru
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Buat proyek dan pilih tim yang akan bekerja sama menyelesaikannya.
        </p>
    </div>

    {{-- INFORMASI --}}
    <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
        <h3 class="font-semibold text-blue-900">
            Informasi Proyek
        </h3>

        <p class="mt-1 text-sm text-blue-800">
            Proyek menjadi tempat untuk mengelompokkan tugas
            dan mengatur pembagian pekerjaan anggota tim.
        </p>
    </div>

    {{-- NOTIFIKASI ERROR --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">
                Periksa kembali formulir:
            </p>

            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">

        <form action="{{ route('proyek.store') }}"
              method="POST"
              class="space-y-6">

            @csrf

            {{-- NAMA PROYEK --}}
            <div>
                <label for="nama_proyek"
                       class="mb-2 block text-sm font-semibold text-gray-700">
                    Nama Proyek <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="nama_proyek"
                    name="nama_proyek"
                    value="{{ old('nama_proyek') }}"
                    maxlength="255"
                    required
                    placeholder="Contoh: Pengembangan Aplikasi Minderly"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
            </div>

            {{-- DESKRIPSI --}}
            <div>
                <label for="deskripsi"
                       class="mb-2 block text-sm font-semibold text-gray-700">
                    Deskripsi Proyek
                </label>

                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="5"
                    placeholder="Jelaskan tujuan, ruang lingkup, dan hasil yang ingin dicapai dari proyek..."
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >{{ old('deskripsi') }}</textarea>

                <p class="mt-2 text-xs text-gray-400">
                    Jelaskan proyek secara jelas agar anggota memahami tujuan pekerjaan.
                </p>
            </div>

            {{-- PILIH TIM --}}
            <div>

                @if ($selectedTeam)

                    {{-- JIKA MASUK DARI DETAIL TIM --}}
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Tim yang Dipilih
                    </label>

                    <div class="flex items-center gap-3 rounded-xl border border-blue-200 bg-blue-50 p-4">

                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-xl">
                            📁
                        </div>

                        <div>
                            <p class="font-semibold text-gray-800">
                                {{ $selectedTeam->name }}
                            </p>

                            <p class="mt-1 text-xs text-blue-700">
                                Tim otomatis dipilih berdasarkan halaman sebelumnya.
                            </p>
                        </div>

                    </div>

                    {{-- ID TIM DIKIRIM OTOMATIS --}}
                    <input
                        type="hidden"
                        name="team_id"
                        value="{{ $selectedTeam->id }}"
                    >

                @else

                    {{-- JIKA MASUK DARI MENU MANAJEMEN PROYEK --}}
                    <label for="team_id"
                           class="mb-2 block text-sm font-semibold text-gray-700">
                        Pilih Tim <span class="text-red-500">*</span>
                    </label>

                    @if ($teams->isNotEmpty())

                        <select
                            id="team_id"
                            name="team_id"
                            required
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        >

                            <option value="">
                                -- Pilih tim untuk proyek --
                            </option>

                            @foreach ($teams as $team)

                                <option
                                    value="{{ $team->id }}"
                                    {{ (string) old('team_id') === (string) $team->id ? 'selected' : '' }}
                                >
                                    {{ $team->name }}
                                    {{ (int) $team->owner_id === (int) auth()->user()->id_pengguna ? '(Pemilik)' : '(Anggota)' }}
                                </option>

                            @endforeach

                        </select>

                        <p class="mt-2 text-xs text-gray-400">
                            Pilih tim yang akan terlibat dalam proyek ini.
                        </p>

                    @else

                        <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-4">

                            <p class="text-sm font-semibold text-yellow-800">
                                Kamu belum memiliki tim.
                            </p>

                            <p class="mt-1 text-sm text-yellow-700">
                                Buat tim atau bergabung dengan tim terlebih dahulu.
                            </p>

                            <a href="{{ route('teams.create') }}"
                               class="mt-3 inline-flex text-sm font-semibold text-blue-700 hover:underline">
                                + Buat Tim Baru
                            </a>

                        </div>

                    @endif

                @endif

            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">

                <a href="{{ $selectedTeam
                        ? route('teams.show', $selectedTeam->id)
                        : route('proyek.index') }}"
                   class="inline-flex justify-center rounded-xl border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    Batal
                </a>

                <button
                    type="submit"
                    @disabled(!$selectedTeam && $teams->isEmpty())
                    class="inline-flex justify-center rounded-xl bg-[#064B87] px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    + Simpan Proyek
                </button>

            </div>

        </form>

    </div>

</div>
@endsection
