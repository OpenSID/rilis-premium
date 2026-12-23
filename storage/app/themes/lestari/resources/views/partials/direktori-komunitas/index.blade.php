@extends('theme::layouts.right-sidebar')

@php
    $sebutanDesa = ucwords((string) setting('sebutan_desa'));
    $tabs = [['id' => 'kelompok', 'label' => 'Kelompok', 'empty' => 'Belum ada kelompok yang ditampilkan.'], ['id' => 'lembaga', 'label' => 'Lembaga', 'empty' => 'Belum ada lembaga yang ditampilkan.']];
    // Long lists show one batch at a time behind a "show more" button (NN/g, BBC GEL), so the footer and sidebar stay reachable.
    $pageSize = 12;
    // A short list is easier to scan than to search, so the search box only appears for longer lists.
    $searchFrom = 7;
@endphp

@section('content')
    @include('theme::partials.header')
    <div class="contentpage">
        <div class="margin-page">
            <div class="head-module align-center">
                <h1>{{ $title }}</h1>
            </div>
            <div class="box-body mt-20">
                <p class="mb-20 lv-pengantar">
                    Kenali kelompok dan lembaga kemasyarakatan yang aktif di {{ $sebutanDesa }} ini. Pilih salah satu untuk
                    melihat pengurus dan anggotanya.
                </p>

                {{-- The entries come from the internal API, so the page script fills this frame. --}}
                <div
                    class="lv-direktori"
                    lang="id"
                    data-lv-tabs
                    data-lv-direktori
                    data-lv-direktori-api="{{ route('api.direktori-komunitas') }}"
                    data-lv-direktori-langkah="{{ $pageSize }}"
                    data-lv-direktori-cari-min="{{ $searchFrom }}"
                >
                    <noscript>
                        <p class="lv-direktori__kosong">Aktifkan JavaScript pada peramban untuk melihat daftar kelompok
                            dan lembaga.</p>
                    </noscript>

                    <p class="lv-direktori__memuat" data-lv-direktori-memuat hidden>Memuat daftar kelompok dan lembaga…</p>

                    <div class="lv-direktori__kosong" role="alert" data-lv-direktori-galat hidden>
                        <p>Daftar kelompok dan lembaga belum dapat dimuat.</p>
                        <button type="button" class="lv-direktori__pindah">Coba lagi</button>
                    </div>

                    <div class="lv-direktori__kosong" data-lv-direktori-hampa hidden>
                        <p>Belum ada kelompok atau lembaga yang ditampilkan.</p>
                        <p class="text-muted small">
                            Admin {{ mb_strtolower($sebutanDesa) }} dapat menampilkannya dengan memasukkan kelompok atau
                            lembaga ke menu situs.
                        </p>
                    </div>

                    <div data-lv-direktori-isi hidden>
                        <div class="lv-direktori__kontrol">
                            <div class="lv-tabs" role="tablist" aria-label="Jenis komunitas">
                                @foreach ($tabs as $i => $tab)
                                    <button
                                        type="button"
                                        role="tab"
                                        id="lv-direktori-tab-{{ $tab['id'] }}"
                                        aria-controls="lv-direktori-{{ $tab['id'] }}"
                                        aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                                        @if ($i !== 0) tabindex="-1" @endif
                                        data-lv-direktori-tipe="{{ $tab['id'] }}"
                                    >
                                        {{ $tab['label'] }} <span class="lv-direktori__jumlah"></span>
                                    </button>
                                @endforeach
                            </div>
                            <div class="lv-direktori__cari" role="search" data-lv-direktori-cari hidden>
                                <label class="lv-sr" for="lv-direktori-cari">Cari kelompok atau lembaga</label>
                                <svg class="lv-direktori__ikon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="m20 20-3.5-3.5" />
                                </svg>
                                <input id="lv-direktori-cari" type="search" maxlength="100" placeholder="Cari nama, kategori, atau ketua…" autocomplete="off" spellcheck="false">
                            </div>
                        </div>
                        <p class="lv-sr" aria-live="polite" data-lv-direktori-status></p>

                        @foreach ($tabs as $i => $tab)
                            <div role="tabpanel" id="lv-direktori-{{ $tab['id'] }}" aria-labelledby="lv-direktori-tab-{{ $tab['id'] }}" data-lv-direktori-panel @if ($i !== 0) hidden @endif>
                                <ul class="lv-direktori__daftar" data-lv-direktori-daftar></ul>
                                <p class="lv-direktori__kosong" data-lv-direktori-kosong hidden>{{ $tab['empty'] }}</p>
                                <div class="lv-direktori__kosong" data-lv-direktori-nihil hidden>
                                    <p>Tidak ada {{ mb_strtolower($tab['label']) }} yang cocok dengan pencarian.</p>
                                    <p data-lv-direktori-saran hidden></p>
                                </div>
                                <div class="lv-direktori__lagi" data-lv-direktori-lagi hidden>
                                    <p data-lv-direktori-info></p>
                                    <button type="button" class="lv-direktori__pindah"></button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <template data-lv-direktori-kartu>
                        <li class="lv-direktori__kartu">
                            <img class="lv-direktori__logo" src="" alt="" loading="lazy" width="64" height="64">
                            <div class="lv-direktori__isi">
                                <h2 class="lv-direktori__nama"></h2>
                                <p class="lv-direktori__kategori"></p>
                                <p class="lv-direktori__ketua" hidden></p>
                            </div>
                        </li>
                    </template>
                </div>
            </div>
        </div>
        @include('theme::partials.footer')
    </div>
@endsection

@push('scripts')
    @php
        // The file time in the URL makes browsers fetch a fresh copy after an update.
        $script = 'fitur/direktori-komunitas/direktori-komunitas.js';
    @endphp
    <script src="{{ theme_asset($script, ['v' => @filemtime(theme_full_path() . '/assets/' . $script) ?: VERSION]) }}" defer></script>
@endpush
