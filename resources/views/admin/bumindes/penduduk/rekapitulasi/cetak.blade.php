@extends('admin.layouts.print_layout')

@section('title', $file)

@includeWhen($is_landscape ?? false, 'admin.layouts.components.print_landscape')

@push('css')
<style>
    body {
        orientation: landscape;
    }

    .textx {
        mso-number-format: "\@";
    }

    td,
    th {
        font-size: 8pt;
        mso-number-format: "\@";
    }

    table#ttd td {
        text-align: center;
        white-space: nowrap;
    }

    .underline {
        text-decoration: underline;
    }

    @page {
        size: landscape;
        margin: 1cm;
    }
</style>
@endpush

@section('content')
    @include('admin.bumindes.penduduk.rekapitulasi._content')
@endsection