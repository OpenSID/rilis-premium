@extends('theme::template')

@section('layout')
    @include('theme::partials.header')
    @include('theme::partials.beranda.kerangka', [
        'bagian' => ['tidak_ditemukan'],
        'kerangkaKelas' => 'lv-shell lv-shell--isi',
        'lvTidakDitemukan' => [
            'judul' => ($judulPesan ?? '') ?: 'Halaman belum tersedia',
            'pesan' => strip_tags($isiPesan ?? '') ?: 'Halaman ini belum dibuka untuk umum atau sedang disiapkan. Silakan kembali ke beranda atau cari informasi lain di bawah.',
            'menu' => empty($judulPesan),
        ],
    ])
    @include('theme::partials.footer')
@endsection
