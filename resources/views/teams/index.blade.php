
@extends('layouts.app')

@section('content')

@php
    // Identitas pengguna yang sedang login.
    $idPenggunaLogin = auth()->user()->id_pengguna;
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Kolaborasi Tim
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola tim dan bekerja sama menyelesaikan proyek.
            </p>
        </div>

        <a href="{{ route('teams.create') }}"
           class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-3 font-semibold text-white transition hover:bg-blue-700">
            + Buat Tim Baru
        </a>
    </div>

    {{-- NOTIFIKASI BERHASIL --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
            <p class="mb-2 font-semibold">
                Ada data yang perlu diperbaiki:
            </p>

            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">
                Total Tim
            </p>

            <p class="mt-2 text-3xl font-bold text-gray-800">
                {{ $totalTim }}
            </p>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">
                Total Anggota Tim
            </p>

            <p class="mt-2 text-3xl font-bold text-gray-800">
                {{ $totalAnggota }}
            </p>
        </div>

    </div>

    {{-- DAFTAR TIM --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="border-b border-gray-100 p-6">
            <h2 class="text-lg font-bold text-gray-800">
                Daftar Tim
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Pilih tim untuk melihat anggota dan mengelola proyek.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                {{-- HEADER TABEL --}}
                <thead class="bg-gray-50">
                    <tr class="text-sm text-gray-500">

                        <th class="px-6 py-4 font-semibold">
                            No.
                        </th>

                        <th class="px-6 py-4 font-semibold">
                            Nama Tim
                        </th>

                        <th class="px-6 py-4 font-semibold">
                            Anggota
                        </th>

                        <th class="px-6 py-4 text-center font-semibold">
                            Aksi
                        </th>

                    </tr>
                </thead>

                {{-- ISI TABEL --}}
                <tbody class="divide-y divide-gray-100">

                    @forelse ($teams as $team)

                        @php
                            // Periksa apakah pengguna merupakan owner tim.
                            $isOwner = (int) $team->owner_id === (int) $idPenggunaLogin;
                        @endphp

                        <tr class="transition hover:bg-gray-50">

                            {{-- NOMOR --}}
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $loop->iteration }}
                            </td>

                            {{-- NAMA TIM --}}
                            <td class="px-6 py-4">

                                <a href="{{ route('teams.show', $team->id) }}"
                                   class="font-semibold text-blue-600 hover:text-blue-800">
                                    {{ $team->name }}
                                </a>

                                @if ($isOwner)
                                    <span class="ml-2 rounded-full bg-green-50 px-2 py-1 text-xs font-medium text-green-700">
                                        Owner
                                    </span>
                                @endif

                            </td>

                            {{-- JUMLAH ANGGOTA --}}
                            <td class="px-6 py-4">

                                <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-sm font-medium text-blue-700">
                                    {{ $team->members_count + 1 }} anggota
                                </span>

                            </td>

                            {{-- AKSI --}}
                            <td class="px-6 py-4">

                                <div class="flex flex-wrap items-center justify-center gap-2">

                                    {{-- DETAIL --}}
                                    <a href="{{ route('teams.show', $team->id) }}"
                                       class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                        Detail
                                    </a>

                                    {{-- EDIT DAN HAPUS KHUSUS OWNER --}}
                                    @if ($isOwner)

                                        <a href="{{ route('teams.show', $team->id) }}#pengaturan-tim"
                                           class="rounded-lg bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-100">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('teams.destroy', $team->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus tim {{ addslashes($team->name) }}? Tindakan ini tidak dapat dibatalkan.')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100"
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">

                                <p class="font-semibold text-gray-700">
                                    Belum Ada Tim
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    Buat tim pertama untuk mulai berkolaborasi.
                                </p>

                                <a href="{{ route('teams.create') }}"
                                   class="mt-4 inline-flex rounded-xl bg-blue-600 px-5 py-2.5 font-semibold text-white hover:bg-blue-700">
                                    + Buat Tim
                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
