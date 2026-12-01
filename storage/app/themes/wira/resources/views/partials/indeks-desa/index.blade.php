@extends('theme::layouts.full-content')

@section('content')
    <nav role="navigation" aria-label="navigation" class="breadcrumb">
        <ol>
            <li><a href="{{ site_url('/') }}">Beranda</a></li>
            <li aria-current="page">Indeks Desa</li>
        </ol>
    </nav>

    <h1 class="text-h2">
        Indeks Desa {{ $tahun }}
    </h1>
    <section class="content pt-2">
        @include('web.indeks_desa.konten', ['tahun' => $tahun])
    </section>
@endsection
