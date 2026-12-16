<style>
    .error {
        color: #dd4b39;
    }
</style>
<h3>Surat {{ $surat['nama'] }}</h3>
<div class="box box-info">
    <div class="box-body">
        <form id="validasi" action="{{ $form_action }}" method="POST" target="_blank" class="form-surat form-horizontal">
            @csrf
            <input type="hidden" id="url_surat" name="url_surat" value="{{ $url }}">
            <input type="hidden" id="url_remote" name="url_remote" value="{{ route('surat.nomor_surat_duplikat') }}">
            <div class="form-group cari_nik">
                <label for="nik" class="col-sm-3 control-label">NIK / Nama {{ $pemohon ?? '' }}</label>
                <div class="col-sm-6 col-lg-4">
                    <select class="form-control input-sm readonly-permohonan readonly-periksa" id="nik" name="nik" style ="width:100%;">
                        @if ($individu)
                            <option value="{{ $individu['id'] }}" selected>{{ $individu['nik'] . ' - ' . $individu['tag_id_card'] . ' - ' . $individu['nama'] }}</option>
                        @endif
                    </select>
                </div>
            </div>

            @includeWhen($individu, 'admin.permohonan_surat.konfirmasi_pemohon')

            <div class="row jar_form">
                <label for="nomor" class="col-sm-3"></label>
                <div class="col-sm-8">
                    <input class="required" type="hidden" name="nik" value="{{ $individu['id'] }}">
                </div>
            </div>

            @include('admin.surat.nomor_surat')
            @include('admin.surat.kode_isian')
            @includeWhen((int) $surat->masa_berlaku > 0, 'admin.surat.form_tgl_berlaku')
            @include('admin.surat.form_pamong')
        </form>
    </div>
    @include('admin.layouts.components.tombol_cetak')
</div>

<textarea id="isian_form" hidden="hidden">{{ $isian_form }}</textarea>
