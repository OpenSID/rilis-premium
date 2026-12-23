@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp
{{-- Footer semua halaman (tampilan Modern) --}}
@include('theme::partials.beranda.kerangka', [
    'bagian' => ['widget_bawah', 'footer'],
    'kerangkaKelas' => 'lv-shell lv-shell--footer',
])
