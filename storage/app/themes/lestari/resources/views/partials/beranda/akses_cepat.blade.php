@php
    $lvUrlStatistikAwal = $lvUrlStatistik();
    // Tautan hanya tampil bila menu halamannya terdaftar dan aktif (kunci sama dengan hak_akses_menu() di inti).
    $lvAktif = $lvLinkMenuAktif();
    $lvUrlApb = ! empty($transparansi['data_widget']) ? '#transparansi' : (isset($lvAktif['informasi_publik']) ? site_url('informasi-publik') : null);
    $lvAkses = array_values(array_filter([
        setting('layanan_mandiri') ? ['Surat Online', 'Ajukan dari rumah', 'file', site_url('layanan-mandiri/masuk')] : null,
        isset($lvAktif['pengaduan']) ? ['Pengaduan', 'Sampaikan aspirasi', 'message', site_url('pengaduan')] : null,
        $lvUrlStatistikAwal ? ['Statistik', 'Data penduduk', 'chart', $lvUrlStatistikAwal] : null,
        isset($lvAktif['peta']) ? ['Peta ' . $sebutanDesa, 'Wilayah & lokasi', 'map', site_url('peta')] : null,
        isset($lvAktif['lapak']) ? ['Lapak ' . $sebutanDesa, 'Produk warga', 'store', site_url('lapak')] : null,
        $lvUrlApb ? ['APB ' . $sebutanDesa, 'Transparansi dana', 'wallet', $lvUrlApb] : null,
    ]));
@endphp

<div class="lv-wrap lv-quick-wrap">
    <nav class="lv-quick" aria-label="Akses cepat">
        @foreach ($lvAkses as [$judul, $sub, $ikon, $url])
            <a href="{{ $url }}">
                <span class="lv-quick__ic">{!! $svg($ikon) !!}</span>
                <span><b>{{ $judul }}</b><small>{{ $sub }}</small></span>
            </a>
        @endforeach
    </nav>
</div>
