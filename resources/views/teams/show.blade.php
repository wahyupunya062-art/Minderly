
@extends('layouts.app')

@section('content')

@php
    $pengguna = auth()->user();

    $isOwner = (int) $pengguna->id_pengguna
        === (int) $team->owner_id;

    $totalAnggota = $team->members->count() + 1;
    $projects = $projects ?? $team->projects ?? collect();
@endphp

<div class="mx-auto max-w-7xl space-y-6">

    {{-- HEADER TIM --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <a href="{{ route('teams.index') }}"
               class="text-sm font-medium text-blue-600 hover:text-blue-800">
                &larr; Kembali ke Kolaborasi Tim
            </a>

            <h1 class="mt-3 text-2xl font-bold text-gray-800">
                {{ $team->name }}
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelompok kolaborasi Minderly
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">

            <span class="rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">
                {{ $totalAnggota }} anggota
            </span>

            <a href="{{ route('teams.chat.index', $team->id) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white hover:bg-indigo-700">
                💬 Chat Tim
            </a>

            {{-- TOMBOL MANAJEMEN PROYEK --}}
            <a href="{{ route('teams.projects.index', $team->id) }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 font-semibold text-white transition hover:bg-blue-700">
                📁 Manajemen Proyek
            </a>

        </div>

    </div>


    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">

            <p class="mb-2 font-semibold">
                Terdapat kesalahan:
            </p>

            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    {{-- TAUTAN UNDANGAN --}}
    @if (session('invite_url'))

        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">

            <p class="font-semibold text-blue-800">
                Tautan undangan berhasil dibuat!
            </p>

            <div class="mt-3 flex flex-col gap-2 sm:flex-row">

                <input
                    type="text"
                    readonly
                    value="{{ session('invite_url') }}"
                    id="inviteLink"
                    class="min-w-0 flex-1 rounded-lg border border-blue-200 bg-white px-4 py-2 text-sm">

                <button
                    type="button"
                    onclick="navigator.clipboard.writeText(document.getElementById('inviteLink').value).then(() => alert('Tautan berhasil disalin!'))"
                    class="rounded-lg bg-blue-600 px-5 py-2 font-semibold text-white hover:bg-blue-700">

                    Salin Tautan

                </button>

            </div>

        </div>

    @endif


    {{-- INFORMASI TIM --}}
    <section id="informasi-tim"
        class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-bold text-gray-800">
            Informasi Tim
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Informasi kelompok kerja dan anggota yang tergabung.
        </p>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="rounded-xl bg-blue-50 p-5">

                <p class="text-sm text-gray-500">
                    Total Anggota
                </p>

                <p class="mt-2 text-3xl font-bold text-blue-600">
                    {{ $totalAnggota }}
                </p>

            </div>

            <div class="rounded-xl bg-purple-50 p-5">

                <p class="text-sm text-gray-500">
                    Total Proyek
                </p>

                <p class="mt-2 text-3xl font-bold text-purple-600">
                    {{ $projects->count() }}
                </p>

            </div>

        </div>

    </section>


    {{-- PENGATURAN TIM --}}
    @if ($isOwner)

        <section id="pengaturan-tim"
            class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                <div>

                    <h2 class="text-lg font-bold text-gray-800">
                        Pengaturan Tim
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Kelola nama dan keberadaan kelompok tim.
                    </p>

                </div>

                <div class="flex gap-3">

                    {{-- EDIT TIM --}}
                    <button
                        type="button"
                        onclick="document.getElementById('modalEditTim').classList.remove('hidden')"
                        class="rounded-xl bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-700">

                        ✏️ Edit

                    </button>

                    {{-- HAPUS TIM --}}
                    <form
                        action="{{ route('teams.destroy', $team->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus tim ini? Semua hubungan proyek dan data kolaborasi tim juga akan dihapus.')">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="rounded-xl bg-red-600 px-5 py-3 font-semibold text-white hover:bg-red-700">

                            🗑 Hapus

                        </button>

                    </form>

                </div>

            </div>

        </section>


        {{-- MODAL EDIT TIM --}}
        <div
            id="modalEditTim"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">

            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">

                <div class="flex items-center justify-between">

                    <h2 class="text-xl font-bold text-gray-800">
                        Edit Nama Tim
                    </h2>

                    <button
                        type="button"
                        onclick="document.getElementById('modalEditTim').classList.add('hidden')"
                        class="text-2xl text-gray-400 hover:text-gray-700">

                        &times;

                    </button>

                </div>

                <form
                    action="{{ route('teams.update', $team->id) }}"
                    method="POST"
                    class="mt-5">

                    @csrf
                    @method('PUT')

                    <label for="name"
                           class="mb-2 block text-sm font-semibold text-gray-700">

                        Nama Tim

                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ $team->name }}"
                        maxlength="100"
                        required
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    <div class="mt-6 flex justify-end gap-3">

                        <button
                            type="button"
                            onclick="document.getElementById('modalEditTim').classList.add('hidden')"
                            class="rounded-xl border border-gray-300 px-5 py-3 font-semibold text-gray-600 hover:bg-gray-50">

                            Batal

                        </button>

                        <button
                            type="submit"
                            class="rounded-xl bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-700">

                            Simpan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    @endif


    {{-- TAMBAH ANGGOTA --}}
    @if ($isOwner)

        <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

            <h2 class="text-lg font-bold text-gray-800">
                Tambah Anggota
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Masukkan email pengguna yang sudah terdaftar di Minderly.
            </p>

            <form
                action="{{ route('teams.members.store', $team->id) }}"
                method="POST"
                class="mt-5 flex flex-col gap-3 sm:flex-row">

                @csrf

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com"
                    required
                    class="min-w-0 flex-1 rounded-xl border border-gray-300 px-4 py-4 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                <button
                    type="submit"
                    class="rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700">

                    + Tambah Anggota

                </button>

            </form>


            {{-- UNDANGAN --}}
            <div class="mt-5 border-t border-gray-100 pt-5">

                <h3 class="font-semibold text-gray-800">
                    Undang Anggota Melalui Link
                </h3>

                <form
                    action="{{ route('teams.invite.generate', $team->id) }}"
                    method="POST"
                    class="mt-3">

                    @csrf

                    <button
                        type="submit"
                        class="rounded-xl border border-blue-200 px-5 py-3 font-semibold text-blue-600 hover:bg-blue-50">

                        🔗 Buat Link Undangan

                    </button>

                </form>

            </div>

        </section>

    @endif


    {{-- DAFTAR ANGGOTA --}}
    <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="border-b border-gray-100 p-6">

            <h2 class="text-lg font-bold text-gray-800">
                Anggota Tim
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Daftar pengguna yang bergabung dengan tim ini.
            </p>

        </div>


        <div class="divide-y divide-gray-100">

            {{-- OWNER --}}
            <div class="flex items-center justify-between gap-4 p-5">

                <div>

                    <p class="font-semibold text-gray-800">
                        {{ $team->owner->nama ?? $team->owner->name ?? $team->owner->email ?? 'Pemilik Tim' }}
                    </p>

                    <p class="mt-1 text-sm text-gray-500">
                        {{ $team->owner->email ?? '-' }}
                    </p>

                </div>

                <span class="rounded-full bg-blue-100 px-4 py-2 text-xs font-semibold text-blue-700">
                    Pemilik
                </span>

            </div>


            {{-- ANGGOTA LAIN --}}
            @forelse ($team->members as $member)

                <div class="flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">

                    <div>

                        <p class="font-semibold text-gray-800">
                            {{ $member->pengguna->nama ?? $member->pengguna->name ?? $member->pengguna->email ?? 'Anggota' }}
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ $member->pengguna->email ?? '-' }}
                        </p>

                    </div>

                    <div class="flex items-center gap-3">

                        <span class="rounded-full bg-gray-100 px-4 py-2 text-xs font-semibold text-gray-600">
                            Member
                        </span>

                        {{-- HAPUS ANGGOTA --}}
                        @if ($isOwner)

                            <form
                                action="{{ route('teams.members.destroy', [$team->id, $member->id]) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus anggota ini dari tim?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">

                                    Hapus

                                </button>

                            </form>

                        @endif

                    </div>

                </div>

            @empty

                <div class="p-8 text-center">

                    <p class="font-semibold text-gray-700">
                        Belum ada anggota lain.
                    </p>

                    <p class="mt-1 text-sm text-gray-500">
                        Tambahkan anggota agar dapat mulai berkolaborasi.
                    </p>

                </div>

            @endforelse

        </div>

    </section>

</div>

@endsection
