@php
    $lvUrlStatistikAwal = $lvUrlStatistik();
    $lvUrlBantuan = $lvUrlStatistik('bantuan_penduduk');

    // Tiap halaman hanya ditautkan bila menunya terdaftar dan aktif. Kunci harus sama dengan yang dicek
    // controller core lewat hak_akses_menu(); bila tidak, halaman berakhir di "Halaman belum tersedia".
    $lvAktif = $lvLinkMenuAktif();
    $lvItem = static fn (string $judul, string $ikon, string $url, string $kunci) => isset($lvAktif[$kunci]) ? [$judul, $ikon, $url] : null;

    // IDM dan Kesehatan terdaftar dengan parameter (status-idm/{tahun}, data-kesehatan/stunting) dan controller
    // mencocokkan link lengkap itu, jadi tautannya memakai link menu yang terdaftar (IDM: tahun terbaru).
    $lvLinkAwalan = static function (string $awalan) use ($lvAktif) {
        $cocok = collect(array_keys($lvAktif))->filter(static fn ($k) => str_starts_with($k, $awalan))->sortDesc()->first();

        return $cocok ? site_url($cocok) : null;
    };
    $lvUrlIdm = $lvLinkAwalan('status-idm/');
    $lvUrlKesehatan = $lvLinkAwalan('data-kesehatan/');

    $lvDirektori = [
        'Data ' . $sebutanDesa => [
            $lvItem('Data Wilayah Administratif', 'map', site_url('data-wilayah'), 'data-wilayah'),
            $lvUrlStatistikAwal ? ['Statistik Penduduk', 'chart', $lvUrlStatistikAwal] : null,
            $lvUrlIdm ? ['Status IDM', 'target', $lvUrlIdm] : null,
            $lvItem('SDGs ' . $sebutanDesa, 'globe', site_url('status-sdgs'), 'status-sdgs'),
            $lvUrlKesehatan ? ['Kesehatan & Stunting', 'heart', $lvUrlKesehatan] : null,
            // Data Vaksinasi disembunyikan sementara: tema belum punya tampilan halaman data-vaksinasi (error 500).
            // Tampilkan lagi bersama perbaikan halaman vaksinasi.
        ],
        'Pemerintahan' => [
            $lvItem('Pemerintah ' . $sebutanDesa, 'users', site_url('pemerintah'), 'pemerintah'),
            $lvItem('Struktur Organisasi', 'users', site_url('struktur-organisasi-dan-tata-kerja'), 'struktur-organisasi-dan-tata-kerja'),
            $lvItem('Produk Hukum', 'book', site_url('peraturan-desa'), 'peraturan-desa'),
            $lvItem('Informasi Publik', 'info', site_url('informasi-publik'), 'informasi_publik'),
            $lvItem('Pembangunan', 'build', site_url('pembangunan'), 'pembangunan'),
            $lvItem('Inventaris ' . $sebutanDesa, 'box', site_url('inventaris'), 'inventaris'),
        ],
        'Layanan Warga' => [
            setting('layanan_mandiri') ? ['Layanan Mandiri', 'file', site_url('layanan-mandiri/masuk')] : null,
            $lvItem('Pengaduan', 'message', site_url('pengaduan'), 'pengaduan'),
            $lvItem('Cek DPT Online', 'vote', site_url('data-dpt'), 'dpt'),
            $lvUrlBantuan ? ['Data Bantuan', 'gift', $lvUrlBantuan] : null,
            $lvItem('Lapak ' . $sebutanDesa, 'store', site_url('lapak'), 'lapak'),
            // Halaman arsip tidak memanggil hak_akses_menu(), jadi selalu tersedia.
            ['Arsip Artikel', 'layers', site_url('arsip')],
        ],
    ];
    $lvDirektori = array_filter(array_map(static fn ($tautan) => array_values(array_filter($tautan)), $lvDirektori));
@endphp

<section class="lv-wrap lv-section" style="padding-bottom: 40px" aria-labelledby="lv-dir-judul">
    <div class="lv-head">
        <h2 class="lv-h2" id="lv-dir-judul">Layanan &amp; Informasi</h2>
        <p style="color: var(--muted); max-width: 420px">Semua data dan layanan publik {{ $namaDesa }} dalam satu tempat.</p>
    </div>
    <div class="lv-dir">
        @foreach ($lvDirektori as $grup => $tautan)
            <div>
                <h3 class="lv-h3">{{ $grup }}</h3>
                @foreach ($tautan as [$judul, $ikon, $url])
                    <a href="{{ $url }}">{!! $svg($ikon) !!}<span>{{ $judul }}</span>{!! $svg('right', 'lv-chev') !!}</a>
                @endforeach
            </div>
        @endforeach
    </div>
</section>
