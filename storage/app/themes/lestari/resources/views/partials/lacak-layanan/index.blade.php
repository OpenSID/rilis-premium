@extends('theme::layouts.right-sidebar')

@php
    $sebutanDesa = mb_strtolower((string) setting('sebutan_desa'));
    $alamatKantor = trim((string) ($desa['alamat_kantor'] ?? ''));
    $teleponKantor = trim((string) ($desa['telepon'] ?? ''));
    // What each status means for the resident and what to do next. The step is the position on the progress track
    // (status 5 has none), the tone colours the label, and the action decides which follow-up block is shown.
    $statuses = [
        0 => ['step' => 0, 'tone' => 'warn', 'action' => 'mandiri', 'note' => 'Persyaratan belum lengkap. Masuk ke Layanan Mandiri untuk melengkapinya.'],
        1 => ['step' => 0, 'tone' => 'proses', 'action' => '', 'note' => 'Petugas sedang memeriksa permohonan dan persyaratannya.'],
        2 => ['step' => 1, 'tone' => 'proses', 'action' => '', 'note' => 'Surat sudah dibuat dan sedang menunggu tanda tangan.'],
        3 => ['step' => 2, 'tone' => 'ok', 'action' => 'kantor', 'note' => "Surat sudah siap. Silakan ambil di kantor {$sebutanDesa}."],
        4 => ['step' => 3, 'tone' => 'selesai', 'action' => '', 'note' => 'Surat sudah diambil. Permohonan ini selesai.'],
        5 => ['step' => -1, 'tone' => 'batal', 'action' => 'mandiri', 'note' => "Permohonan dibatalkan. Lihat alasannya di Layanan Mandiri atau tanyakan ke kantor {$sebutanDesa}."],
    ];
    $steps = ['Diperiksa', 'Tanda tangan', 'Siap diambil', 'Diambil'];
@endphp

@section('content')
    @include('theme::partials.header')
    <div class="contentpage">
        <div class="margin-page">
            <div class="head-module align-center">
                <h1>{{ $title }}</h1>
            </div>
            <div class="lv-lacak" data-lv-lacak data-zona-waktu="{{ config('app.timezone') }}">
                <div class="lv-lacak__formulir" data-lv-lacak-formulir>
                    <div class="lv-lacak__kartu lv-lacak__kartu--form">
                        <div class="lv-lacak__form-utama">
                            <p class="lv-lacak__pengantar">Cek sampai mana surat Anda diproses. Tidak perlu masuk akun.</p>

                            <noscript>
                                <p class="lv-lacak__galat">Aktifkan JavaScript pada peramban untuk mengecek status permohonan.</p>
                            </noscript>

                            <div class="lv-lacak__galat" role="alert" tabindex="-1" data-lv-lacak-galat hidden>
                                <p class="lv-lacak__galat-judul" data-lv-lacak-galat-judul></p>
                                <ul data-lv-lacak-galat-daftar></ul>
                            </div>

                            {{-- Hidden until the script runs: the endpoint answers JSON, so a plain form post would show raw data. --}}
                            <form method="POST" action="{{ route('web.lacak-layanan.check') }}" class="lv-lacak__form" novalidate data-lv-lacak-form hidden>
                                @csrf
                                <div class="lv-lacak__baris">
                                    <div class="lv-lacak__isian">
                                        <label for="lacak-kode">Kode Permohonan</label>
                                        <p id="lacak-kode-bantuan" class="lv-lacak__bantuan">Contoh: S-4821. Cukup ketik 4 angkanya.</p>
                                        <p id="lacak-kode-galat" class="lv-lacak__galat-isian" data-lv-lacak-galat-isian="kode" hidden>
                                            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                                                <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2" />
                                                <path d="M12 7.5v5.5M12 16.5v.01" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" />
                                            </svg>
                                            <span data-lv-lacak-galat-teks></span>
                                        </p>
                                        <input
                                            type="text"
                                            id="lacak-kode"
                                            name="kode"
                                            class="lv-lacak__input lv-lacak__input--angka"
                                            inputmode="numeric"
                                            maxlength="8"
                                            autocomplete="off"
                                            aria-describedby="lacak-kode-bantuan"
                                            required
                                        />
                                        <details class="lv-lacak__panduan">
                                            <summary>Di mana kode ini?</summary>
                                            <div class="lv-lacak__panduan-isi">
                                                <ol class="lv-lacak__langkah">
                                                    <li><span>Masuk ke <a href="{{ url('layanan-mandiri') }}">Layanan Mandiri</a>.</span></li>
                                                    <li><span>Buka menu <b>Surat</b>.</span></li>
                                                    <li><span>Lihat kolom <b>Kode Permohonan</b>.</span></li>
                                                </ol>
                                                <p class="lv-lacak__panduan-catatan">Belum punya akun Layanan Mandiri? Tanyakan kode ke petugas di kantor {{ $sebutanDesa }}.</p>
                                            </div>
                                        </details>
                                    </div>

                                    <div class="lv-lacak__isian">
                                        <label for="lacak-hp">4 angka terakhir HP</label>
                                        <p id="lacak-hp-bantuan" class="lv-lacak__bantuan">Nomor HP saat mengajukan surat.</p>
                                        <p id="lacak-hp-galat" class="lv-lacak__galat-isian" data-lv-lacak-galat-isian="hp" data-lv-lacak-galat-pendek="Isi 4 angka." hidden>
                                            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                                                <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2" />
                                                <path d="M12 7.5v5.5M12 16.5v.01" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" />
                                            </svg>
                                            <span data-lv-lacak-galat-teks></span>
                                        </p>
                                        <input
                                            type="text"
                                            id="lacak-hp"
                                            name="hp"
                                            class="lv-lacak__input lv-lacak__input--angka lv-lacak__input--hp"
                                            inputmode="numeric"
                                            pattern="[0-9]{4}"
                                            maxlength="4"
                                            autocomplete="off"
                                            aria-describedby="lacak-hp-bantuan"
                                            required
                                        />
                                    </div>
                                </div>

                                <div class="lv-lacak__isian">
                                    <label for="lacak-captcha">Ketik kode pada gambar</label>
                                    <p id="lacak-captcha-bantuan" class="lv-lacak__bantuan">
                                        @if ($captchaCaseSensitive ?? true)
                                            Perhatikan huruf besar dan kecil.
                                        @endif
                                        Gambar kurang jelas? Tekan <b>Ganti</b> untuk gambar baru.
                                    </p>
                                    <p id="lacak-captcha-galat" class="lv-lacak__galat-isian" data-lv-lacak-galat-isian="captcha_code" hidden>
                                        <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                                            <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2" />
                                            <path d="M12 7.5v5.5M12 16.5v.01" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" />
                                        </svg>
                                        <span data-lv-lacak-galat-teks></span>
                                    </p>
                                    <div class="lv-lacak__captcha">
                                        <img src="{{ route('captcha') }}" alt="Gambar kode yang harus diketik" width="150" height="40" data-lv-lacak-captcha />
                                        <button type="button" class="lv-lacak__ganti" data-lv-lacak-captcha-ulang>
                                            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                                                <path d="M20 11a8 8 0 1 0-2.3 5.7M20 4v7h-7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            Ganti
                                        </button>
                                        <input
                                            type="text"
                                            id="lacak-captcha"
                                            name="captcha_code"
                                            class="lv-lacak__input lv-lacak__input--captcha"
                                            maxlength="6"
                                            autocomplete="off"
                                            autocapitalize="off"
                                            spellcheck="false"
                                            aria-describedby="lacak-captcha-bantuan"
                                            required
                                        />
                                    </div>
                                </div>

                                <button type="submit" class="lv-lacak__kirim" data-lv-lacak-kirim>Cek Status</button>
                            </form>
                        </div>

                        {{-- Wide screens show the help beside the form, always open. Narrow screens use the collapsible copy under the code field instead. --}}
                        <aside class="lv-lacak__bantu" aria-labelledby="lacak-bantu-judul">
                            <h2 id="lacak-bantu-judul" class="lv-lacak__subjudul">Di mana kode ini?</h2>
                            <ol class="lv-lacak__langkah">
                                <li><span>Masuk ke <a href="{{ url('layanan-mandiri') }}">Layanan Mandiri</a>.</span></li>
                                <li><span>Buka menu <b>Surat</b>.</span></li>
                                <li><span>Lihat kolom <b>Kode Permohonan</b>.</span></li>
                            </ol>
                            <p class="lv-lacak__panduan-catatan">Belum punya akun Layanan Mandiri? Tanyakan kode ke petugas di kantor {{ $sebutanDesa }}.</p>
                            @if ($teleponKantor !== '')
                                <div class="lv-lacak__bantu-kontak">
                                    <p>Butuh bantuan?</p>
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $teleponKantor) }}">{{ $teleponKantor }}</a>
                                </div>
                            @endif
                        </aside>
                    </div>

                    @if ($teleponKantor !== '')
                        <p class="lv-lacak__hubungi">
                            Butuh bantuan? Hubungi kantor {{ $sebutanDesa }} di
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $teleponKantor) }}">{{ $teleponKantor }}</a>.
                        </p>
                    @endif
                </div>

                <section class="lv-lacak__kartu lv-lacak__hasil" aria-labelledby="lacak-hasil-judul" tabindex="-1" data-lv-lacak-hasil hidden>
                    <div class="lv-lacak__hasil-kepala">
                        <p class="lv-lacak__kode">Kode <span data-lv-lacak-isi="kode"></span></p>
                        <p class="lv-lacak__status" data-lv-lacak-isi="status_label"></p>
                    </div>
                    <h2 id="lacak-hasil-judul" class="lv-lacak__surat" data-lv-lacak-isi="jenis_surat"></h2>

                    <div class="lv-lacak__lanjut" data-lv-lacak-lanjut>
                        <p data-lv-lacak-catatan></p>
                        <div class="lv-lacak__kantor" data-lv-lacak-aksi="kantor" hidden>
                            @if ($alamatKantor !== '')
                                <p>
                                    <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                                        <path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z" fill="none" stroke="currentColor" stroke-width="2" />
                                        <circle cx="12" cy="9.5" r="2.5" fill="none" stroke="currentColor" stroke-width="2" />
                                    </svg>
                                    <span>{{ $alamatKantor }}</span>
                                </p>
                            @endif
                            @if ($teleponKantor !== '')
                                <p>
                                    <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                                        <path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                    </svg>
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $teleponKantor) }}">{{ $teleponKantor }}</a>
                                </p>
                            @endif
                        </div>
                        <p class="lv-lacak__aksi" data-lv-lacak-aksi="mandiri" hidden>
                            <a class="lv-lacak__tautan-aksi" href="{{ url('layanan-mandiri') }}">Masuk Layanan Mandiri</a>
                        </p>
                    </div>

                    <div class="lv-lacak__tahapan" data-lv-lacak-tahap>
                        <h3 class="lv-lacak__subjudul" id="lacak-tahap-judul">Tahapan</h3>
                        <ol class="lv-lacak__tahap" aria-labelledby="lacak-tahap-judul">
                            @foreach ($steps as $step)
                                <li class="lv-lacak__tahap-item">
                                    <span class="lv-lacak__tahap-titik" aria-hidden="true"></span>
                                    <span class="lv-lacak__tahap-nama">{{ $step }}</span>
                                    <span class="lv-lacak__sr" data-lv-lacak-tahap-status></span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                    <dl class="lv-lacak__waktu">
                        <div>
                            <dt>Diajukan</dt>
                            <dd data-lv-lacak-isi="tanggal_diajukan"></dd>
                        </div>
                        <div>
                            <dt>Terakhir diperbarui</dt>
                            <dd data-lv-lacak-isi="tanggal_diperbarui"></dd>
                        </div>
                    </dl>

                    <button type="button" class="lv-lacak__kedua" data-lv-lacak-ulang>Cek permohonan lain</button>
                </section>

                <template data-lv-lacak-keterangan>
                    @foreach ($statuses as $status => $info)
                        <p data-status="{{ $status }}" data-tahap="{{ $info['step'] }}" data-nada="{{ $info['tone'] }}" data-aksi="{{ $info['action'] }}">{{ $info['note'] }}</p>
                    @endforeach
                </template>
            </div>
        </div>
        @include('theme::partials.footer')
    </div>
@endsection

@push('scripts')
    @php
        // The file time in the URL makes browsers fetch a fresh copy after an update.
        $script = 'fitur/lacak-layanan/lacak-layanan.js';
    @endphp
    <script src="{{ theme_asset($script, ['v' => @filemtime(theme_full_path() . '/assets/' . $script) ?: VERSION]) }}" defer></script>
@endpush
