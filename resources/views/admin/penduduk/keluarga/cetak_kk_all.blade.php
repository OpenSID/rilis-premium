<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <title>{{ ucwords($file ?? '') }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link href="{{ asset('css/report.css') }}" rel="stylesheet">
    {{-- The family card is a landscape document with a wide member table. --}}
    <style>
        @page {
            size: A4 landscape;
        }
    </style>
    @include('admin.layouts.components.headjs', ['is_landscape' => true])
    @include('admin.layouts.components.print_landscape')
    @stack('css')
    @stack('scripts')
</head>

<body class="landscape">
    <div id="container">
        <link href="{{ asset('css/report.css') }}" rel="stylesheet" type="text/css">
        @foreach ($all_kk as $kk)
            <div @if(! $loop->last) style="page-break-after: always;" @endif>
                @include('admin.penduduk.keluarga.cetak_kk', $kk)
            </div>
        @endforeach
    </div>
</body>
