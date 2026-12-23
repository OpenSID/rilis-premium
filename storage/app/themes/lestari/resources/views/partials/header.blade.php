@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp
{{-- Header semua halaman (tampilan Modern) --}}
@include('theme::partials.beranda.kerangka', [
    'bagian' => ['topbar', 'header', 'widget_atas'],
    'kerangkaId' => 'lv-beranda',
    'kerangkaKelas' => 'lv-shell',
    'kerangkaSkrip' => true,
])
