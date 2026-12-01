{{--
    Tampilan bawaan halaman publik Indeks Desa (domain/indeks-desa/{tahun}), dipakai bila tema
    tidak menyediakan partials/indeks-desa/index.blade.php. Isi ada di web/indeks_desa/konten.blade.php.
--}}
@extends('theme::layouts.full-content')

@section('content')
    <nav role="navigation" aria-label="navigation" class="breadcrumb">
        <ol>
            <li><a href="{{ site_url('/') }}">Beranda</a></li>
            <li aria-current="page">Indeks Desa</li>
        </ol>
    </nav>

    <h1 style="font-size: 1.6rem; font-weight: 800; margin: 8px 0;">Indeks Desa {{ $tahun }}</h1>

    @include('web.indeks_desa.konten', ['tahun' => $tahun])
@endsection
