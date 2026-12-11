
@extends('layouts.kuesioner')

@section('title', 'Kuesioner Profil - Minderly')

@section('content')
@if (session('warning'))
    <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
        <div class="flex items-start gap-3">
            <span class="font-bold">!</span>

            <div>
                <p class="font-semibold">
                    Kuesioner Belum Lengkap
                </p>

                <p class="mt-1">
                    {{ session('warning') }}
                </p>
            </div>
        </div>
    </div>
@endif
<div class="max-w-6xl mx-auto space-y-6">

    {{-- JUDUL --}}
    <div>
        <span class="text-xs font-bold tracking-wider text-blue-700 uppercase">
            Profil Kompetensi
        </span>

        <h1 class="text-2xl font-bold text-gray-800 mt-2">
            Kenali Kemampuan dan Gaya Kerjamu
        </h1>

        <p class="text-sm text-gray-500 mt-2 leading-relaxed">
            Jawabanmu akan digunakan Minderly untuk merekomendasikan
            pembagian tugas kelompok berdasarkan kompetensi,
            tanggung jawab, dan ketersediaan waktu.
        </p>
    </div>

    {{-- PETUNJUK --}}
    <div class="rounded-xl border border-blue-100 bg-blue-50 p-5">
        <h2 class="font-semibold text-blue-900">
            Petunjuk Pengisian
        </h2>

        <p class="mt-1 text-sm text-blue-800">
            Berikan penilaian sesuai kemampuan dan kondisi dirimu saat ini.
        </p>

        <div class="mt-4 grid grid-cols-2 sm:grid-cols-5 gap-3 text-sm text-blue-900">
            @foreach ([
                1 => 'Sangat rendah',
                2 => 'Rendah',
                3 => 'Sedang',
                4 => 'Tinggi',
                5 => 'Sangat tinggi'
            ] as $nilai => $keterangan)
                <div class="bg-white rounded-lg p-2 text-center border border-blue-100">
                    <span class="font-bold block">{{ $nilai }}</span>
                    <span class="text-xs">{{ $keterangan }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- PROGRESS --}}
    <div class="bg-white border border-gray-100 rounded-xl p-5 shadow-sm">
        <div class="flex justify-between items-center mb-3">
            <span class="font-semibold text-gray-700 text-sm">
                Progres Pengisian
            </span>

            <span class="text-sm font-bold text-[#064B87]" id="progressText">
    0 / {{ $jumlahPertanyaan }}
</span>
        </div>

        <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">
            <div id="progressBar"
                 class="h-full bg-[#064B87] rounded-full transition-all duration-300"
                 style="width: 0%">
            </div>
        </div>

        <p class="text-xs text-gray-400 mt-2" id="progressMessage">
            Silakan jawab seluruh pertanyaan.
        </p>
    </div>

    {{-- ERROR --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">
                Periksa kembali jawabanmu.
            </p>

            <ul class="mt-2 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM --}}
    <form action="{{ route('kuesioner.store') }}"
          method="POST"
          id="kuesionerForm"
          class="space-y-6">

        @csrf

        @php
            $nomor = 0;
        @endphp

        @foreach ($pertanyaan as $kategori => $daftarPertanyaan)

            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                {{-- HEADER KATEGORI --}}
                <div class="border-b border-gray-100 px-5 py-4 sm:px-6 bg-gray-50">
                    <h2 class="font-bold text-gray-800">
                        {{ $kategori }}
                    </h2>

                    <p class="text-xs text-gray-500 mt-1">
                        {{ count($daftarPertanyaan) }} pertanyaan
                    </p>
                </div>

                <div class="space-y-6 p-5 sm:p-6">

                    @foreach ($daftarPertanyaan as $field => $teks)

                        @php
                            $nomor++;

                            $nilaiTersimpan = old(
                                $field,
                                $profil ? $profil->{$field} : null
                            );
                        @endphp

                        <fieldset
                            class="border-b border-gray-100 pb-6 last:border-0 last:pb-0"
                            data-question="{{ $field }}"
                        >

                            <legend class="text-sm font-semibold leading-6 text-gray-800">
                                {{ $nomor }}. {{ $teks }}
                            </legend>

                            <div class="mt-4 grid grid-cols-5 gap-2">

                                @for ($rating = 1; $rating <= 5; $rating++)

                                    <label class="cursor-pointer">

                                        <input
                                            type="radio"
                                            name="{{ $field }}"
                                            value="{{ $rating }}"
                                            class="peer sr-only"
                                            required
                                            {{ (string) $nilaiTersimpan === (string) $rating ? 'checked' : '' }}
                                        >

                                        <span class="flex min-h-12 items-center justify-center rounded-xl border border-gray-200 bg-white text-sm font-semibold text-gray-600 transition hover:border-blue-400 peer-checked:border-[#064B87] peer-checked:bg-[#064B87] peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-blue-400">
                                            {{ $rating }}
                                        </span>

                                    </label>

                                @endfor

                            </div>

                            <div class="mt-2 flex justify-between text-xs text-gray-400">
                                <span>Sangat rendah</span>
                                <span>Sangat tinggi</span>
                            </div>

                        </fieldset>

                    @endforeach

                </div>
            </section>

        @endforeach

        {{-- TOMBOL --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex flex-col-reverse gap-3 sm:flex-row sm:justify-between sm:items-center">

            @if ($profil)
                <a href="{{ route('dashboard') }}"
                   class="inline-flex justify-center rounded-xl border border-gray-300 bg-white px-5 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition">
                    Kembali ke Dashboard
                </a>
            @else
                <p class="text-xs text-gray-400">
                    Pastikan semua pertanyaan sudah dijawab.
                </p>
            @endif

            <button
                type="submit"
                class="inline-flex justify-center rounded-xl bg-[#064B87] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">

                {{ $profil ? 'Perbarui Profil Kompetensi' : 'Simpan Profil Kompetensi' }}

            </button>

        </div>

    </form>

</div>

{{-- SCRIPT PROGRESS --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('kuesionerForm');
    const questions = form.querySelectorAll('[data-question]');

    const progressBar = document.getElementById('progressBar');
    const progressText = document.getElementById('progressText');
    const progressMessage = document.getElementById('progressMessage');

    function updateProgress() {

        let terjawab = 0;
        const total = questions.length;

        questions.forEach(function (question) {

            const selected = question.querySelector(
                'input[type="radio"]:checked'
            );

            if (selected) {
                terjawab++;
            }

        });

        const persen = total > 0
            ? (terjawab / total) * 100
            : 0;

        progressBar.style.width = persen + '%';

        progressText.textContent = terjawab + ' / ' + total;

        if (terjawab === total) {
            progressMessage.textContent =
                'Semua pertanyaan sudah dijawab. Profil siap disimpan.';
        } else {
            progressMessage.textContent =
                'Masih ada ' + (total - terjawab) +
                ' pertanyaan yang belum dijawab.';
        }
    }

    form.addEventListener('change', updateProgress);

    updateProgress();

});
</script>
@endsection
