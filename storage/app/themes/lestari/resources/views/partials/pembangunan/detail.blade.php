@extends('theme::layouts.full-content')

@section('content')
	@include('theme::partials.header')
	@include('theme::partials.beranda.kerangka', [
		'bagian' => ['pembangunan_detail'],
		'kerangkaKelas' => 'lv-shell lv-shell--isi',
	])
	@include('theme::partials.footer')
@endsection
