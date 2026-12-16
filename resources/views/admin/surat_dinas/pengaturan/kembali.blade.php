<div class="box-header with-border">
    @include('admin.layouts.components.tombol_kembali', ['url' => route('surat_dinas.index'), 'label' => 'Daftar Surat', 'id' => 'kembali'])

    @if (super_admin() && request()->routeIs('surat_dinas.pengaturan'))
        <a href="javascript:void(0)" id="standar" title="Mengembalikan Standar Spesifikasi Surat" role="button" class="btn btn-social btn-success btn-sm visible-xs-block visible-sm-inline-block visible-md-inline-block visible-lg-inline-block">
            <i class="fa fa-refresh"></i>Mengembalikan Standar Spesifikasi
        </a>
    @endif
</div>
