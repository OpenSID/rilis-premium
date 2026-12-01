@extends('theme::layouts.full-content')

@section('content')
    @include('theme::partials.header')
    <div class="contentpage">
        <div class="margin-page">
            <div class="head-module align-center mb-20">
                <h1>Indeks Desa</h1>
            </div>
        </div>
        <div class="margin-page">
            <div class="head-module align-center mb-20">
                <h2>Indeks Desa {{ $tahun }}</h2>
            </div>
            @include('web.indeks_desa.konten', ['tahun' => $tahun])
        </div>
    </div>
@endsection
