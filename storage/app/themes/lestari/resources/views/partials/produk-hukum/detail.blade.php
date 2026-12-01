@extends('theme::layouts.right-sidebar')

@section('content')
    @include('theme::partials.header')
    @php
        // Satu baris per isian. Isian yang kosong tidak ditampilkan.
        $sebutanDesa = ucwords((string) setting('sebutan_desa'));
        $tanggal = static fn ($nilai) => filled($nilai) ? tgl_indo_dari_str($nilai) : null;
        $isian = [
            'Jenis Peraturan' => $attr['jenis_peraturan'] ?? null,
            'Kategori' => $produkHukum['kategori'] ?? null,
            'Nomor Ditetapkan' => $attr['no_ditetapkan'] ?? null,
            'Tanggal Ditetapkan' => $tanggal($attr['tgl_ditetapkan'] ?? null),
            'Nomor Keputusan' => $attr['no_kep_kades'] ?? null,
            'Tanggal Keputusan' => $tanggal($attr['tgl_kep_kades'] ?? null),
            'Uraian' => $attr['uraian'] ?? null,
            "Nomor Lembaran {$sebutanDesa}" => $attr['no_lembaran_desa'] ?? null,
            "Tanggal Lembaran {$sebutanDesa}" => $tanggal($attr['tgl_lembaran_desa'] ?? null),
            "Nomor Berita {$sebutanDesa}" => $attr['no_berita_desa'] ?? null,
            "Tanggal Berita {$sebutanDesa}" => $tanggal($attr['tgl_berita_desa'] ?? null),
            'Tanggal Kesepakatan' => $tanggal($attr['tgl_kesepakatan'] ?? null),
            'Nomor Laporan' => $attr['no_lapor'] ?? null,
            'Tanggal Laporan' => $tanggal($attr['tgl_lapor'] ?? null),
            'Keterangan' => $attr['keterangan'] ?? null,
            'Tahun' => $produkHukum['tahun'] ?? null,
            'Tanggal Unggah' => $produkHukum['tgl_upload'] ?? null,
        ];
        $isian = array_filter($isian, static fn ($nilai) => filled($nilai));

        // Alamat berkas hanya dipakai bila http/https.
        $alamatAman = static fn ($alamat) => is_string($alamat) && preg_match('#^https?://#i', $alamat) === 1 ? $alamat : null;
        $berkas = $alamatAman($produkHukum['satuan'] ?? null);
        $tautan = $alamatAman($produkHukum['url'] ?? null);

        // Tombol kembali membawa filter yang sedang aktif di daftar.
        $filterKembali = array_filter([
            'tahun' => preg_match('/^\d+$/', (string) request('tahun')) === 1 ? request('tahun') : null,
            'kategori' => preg_match('/^\d+$/', (string) request('kategori')) === 1 ? request('kategori') : null,
            'cari' => filled(request('cari')) ? mb_substr((string) request('cari'), 0, 50) : null,
        ]);
        $urlDaftar = url('peraturan-desa') . ($filterKembali ? '?' . http_build_query($filterKembali) : '');
    @endphp
    <div class="contentpage">
        <div class="margin-page">
            <div class="head-module align-center mb-20">
                <h1>Produk Hukum</h1>
            </div>
        </div>
        <div class="margin-page">
            <div class="head-module align-center mb-20">
                <h2>{{ $produkHukum['nama'] }}</h2>
            </div>
            <div class="headborder flex-center">
                <h2>Rincian Produk Hukum</h2>
            </div>
            <div class="box-body mb-20">
                <div class="table-responsive mb-20 lv-tabel-isian">
                    <table class="table table-striped table-bordered">
                        <tbody>
                            @foreach ($isian as $label => $nilai)
                                <tr>
                                    <td width="25%">{{ $label }}</td>
                                    <td width="1%">:</td>
                                    <td>{{ $nilai }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mb-20 lv-aksi">
                    @if ($berkas)
                        <a class="btn btn-primary" href="{{ $berkas }}" target="_blank" rel="noopener">Lihat Berkas</a>
                        <a class="btn btn-default" href="{{ $berkas }}" download>Unduh Berkas</a>
                    @endif
                    @if ($tautan)
                        <a class="btn btn-primary" href="{{ $tautan }}" target="_blank" rel="noopener noreferrer">Buka Tautan Dokumen</a>
                    @endif
                    <a class="btn btn-default" href="{{ $urlDaftar }}">Kembali ke Daftar</a>
                </div>
                @unless ($berkas || $tautan)
                    <p class="text-muted">Berkas belum tersedia.</p>
                @endunless
            </div>
        </div>
        @include('theme::partials.modulepage')
        @include('theme::partials.footer')
    </div>
@endsection
