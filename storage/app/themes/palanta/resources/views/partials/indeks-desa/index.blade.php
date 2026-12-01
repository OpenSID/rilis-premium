@extends('theme::layouts.full-content')

@section('content')
<h1 class="text-h2">
    Indeks Desa {{ $tahun }}
</h1>
<div class="box-def">
    <div class="box-def-inner">
        <div class="heading-module l-flex">
            <div class="heading-module-inner l-flex">
                <i class="fa fa-cog"></i>
                <h1>Indeks Desa</h1>
            </div>
        </div>
        <div class="box box-info">
            <div class="box-body">
                @include('web.indeks_desa.konten', ['tahun' => $tahun])
            </div>
        </div>
    </div>
</div>
@endsection
