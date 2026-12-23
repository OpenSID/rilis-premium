@extends('theme::layouts.right-sidebar')
@section('widget_atas_di_konten', '1')
@section('content')

	@if (!$cari && empty($judul_kategori))
		@include('theme::partials.beranda.index')
	@else
		{{-- Hasil pencarian & kategori artikel --}}
		@include('theme::partials.beranda.daftar_artikel')
	@endif

	@include('theme::partials.pengumuman')
@endsection
