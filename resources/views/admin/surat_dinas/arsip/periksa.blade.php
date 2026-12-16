@include('admin.pengaturan_surat.asset_tinymce')
@include('admin.layouts.components.asset_datatables')

@extends('admin.layouts.index')

@section('title')
    <h1>
        Periksa Surat {{ ucwords((string) $surat->suratDinas?->nama) }}
    </h1>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('surat_dinas_arsip.index') }}">Arsip Surat Dinas</a></li>
    <li class="active"> Surat {{ ucwords((string) $surat->suratDinas?->nama) }}</li>
    <li class="active"> Periksa Surat</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    <input type="hidden" id="idsurat" value="{{ $surat->id }}">
    <div class="box box-info">
        <div class="box-header with-border">
            <h3 class="box-title">Data Surat</h3>
        </div>

        <div class="box-body form-horizontal">
            <div class="form-group">
                <label class="col-sm-3 control-label">Nomor Surat</label>
                <div class="col-sm-4">
                    <input class="form-control input-sm" type="text" value="{{ $surat->formatpenomoransurat }}" disabled>
                </div>
            </div>
        </div>
    </div>

    @if ($surat->verifikasi_operator == '-1')
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">Alasan Ditolak</h3>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table table-bordered dataTable table-striped table-hover tabel-daftar">
                        <thead class="bg-gray disabled color-palette">
                            <tr>
                                <th>No</th>
                                <th>Pesan</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($surat->tolak as $key => $keterangan)
                                <tr>
                                    <td class="padat">{{ $key + 1 }}</td>
                                    <td>{{ $keterangan->keterangan }}</td>
                                    <td class="padat">{{ $keterangan->created_at?->format('d-m-Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-center" colspan="3">Data Tidak Tersedia</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <div class="box box-info">
        <div class="box-header with-border">
            <h3 class="box-title">Pratinjau Surat</h3>
            <div class="box-tools pull-right">
                <a href="{{ $urlPratinjau }}" target="_blank" class="btn btn-box-tool" title="Buka di Tab Baru"><i class="fa fa-external-link"></i> Buka di Tab Baru</a>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-sm-12">
                    <object data="{{ $urlPratinjau }}#toolbar=0" style="width: 100%; min-height: 600px; height: 800px;" type="application/pdf">
                        <div class="alert alert-warning">
                            <p>Browser Anda tidak mendukung pratinjau PDF langsung. Silakan <a href="{{ $urlPratinjau }}" target="_blank" class="btn btn-xs btn-primary"><i class="fa fa-external-link"></i> Klik Disini</a> untuk melihat atau mengunduh dokumen.</p>
                        </div>
                    </object>
                </div>
            </div>
        </div>
    </div>

    <div class="box box-info">
        <div class="box-header with-border">
            <h3 class="box-title">Lampiran</h3>
        </div>
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-bordered dataTable table-striped table-hover tabel-daftar">
                    <thead class="bg-gray disabled color-palette">
                        <tr>
                            <th>No</th>
                            <th>Nama Dokumen</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (filled($surat->lampiran))
                            <tr>
                                <td class="padat">1</td>
                                <td>Lampiran {{ $surat->suratDinas?->nama }}</td>
                                <td class="padat">
                                    <button type="button" class="btn btn-social btn-flat btn-info btn-sm visible-xs-block visible-sm-inline-block visible-md-inline-block visible-lg-inline-block lampiran" title="Cek Dokumen"><i class="fa fa-eye"></i> Cek Dokumen</button>
                                </td>
                            </tr>
                        @else
                            <tr>
                                <td class="text-center" colspan="3">Tidak Terdapat Lampiran</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        <div class="box-footer text-center">
            @include('admin.layouts.components.tombol_kembali', ['url' => route('surat_dinas_arsip.masuk'), 'label' => 'Daftar Permohonan'])
            @if ($adaPdf)
                <button type="button" class="btn btn-social btn-primary btn-sm preview"><i class="fa fa-file-pdf-o"></i>Lihat PDF</button>
            @elseif ($adaRtf)
                <a href="{{ route('surat_dinas_arsip.unduh', ['tipe' => 'rtf', 'logSuratDinas' => $surat->id]) }}" class="btn btn-flat bg-purple btn-sm" title="Unduh Surat RTF" target="_blank"><i class="fa fa-file-word-o"></i> Unduh File</a>
            @endif

            <button type="button" class="btn btn-social btn-success btn-sm verifikasi" data-ulang="{{ $surat->verifikasi_operator == -1 ? 'true' : 'false' }}"><i class="fa fa-check-circle"></i>{{ $surat->verifikasi_operator == -1 ? 'Kirim Ulang' : 'Setujui' }}</button>

            @if (!$operator)
                <button type="button" class="btn btn-social btn-danger btn-sm ditolak"><i class="fa fa-times"></i>Tolak</button>
            @endif

            @if ($surat->verifikasi_operator == -1 && $operator)
                <button type="button" class="btn btn-social btn-danger btn-sm kembalikan"><i class="fa fa-times"></i>Kembalikan</button>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(function() {
            $('button.verifikasi').click(function(e) {
                e.preventDefault();
                var id = $('#idsurat').val();
                var next = `{{ $next ?? '' }}`;
                var tte = `{{ setting('tte') ?? '' }}`;
                var ulang = $(this).data('ulang')
                var pesan = `Apakah setuju surat ini di teruskan ke ${next}?`
                if (next != '' && ulang) {
                    pesan = `Kirim ulang surat ini untuk diperiksa?`
                } else if (next == '' && tte == '0') {
                    pesan = `Apakah setuju surat ini di teruskan ke Arsip?`
                } else if (next == '' && tte == '1') {
                    pesan = 'Apakah setuju surat ini untuk ditandatangani secara elektronik?'
                }

                var ulr_ajax = {
                    'confirm': `{{ route('surat_dinas_arsip.verifikasi') }}`,
                }

                var redirect = {
                    'confirm': `{{ route('surat_dinas_arsip.masuk') }}`,
                }
                var data = {
                    id: id
                };
                swal2_question(ulr_ajax, redirect, pesan, data, false);
            });

            $('button.ditolak').click(function(e) {
                e.preventDefault();
                var id = $('#idsurat').val();
                var ulr_ajax = `{{ route('surat_dinas_arsip.tolak') }}`;
                var redirect = `{{ route('surat_dinas_arsip.masuk') }}`;
                ditolak(id, ulr_ajax, redirect, 'Konfirmasi Pengembalian Surat', 'Pesan singkat alasan pengembalian', 'Pesan singkat alasan permohonan surat dikembalikan');
            });

            $('button.kembalikan').click(function(e) {
                e.preventDefault();
                var id = $('#idsurat').val();
                var ulr_ajax = `{{ route('surat_dinas_arsip.kembalikan') }}`;
                var redirect = `{{ route('surat_dinas_arsip.masuk') }}`;
                ditolak(id, ulr_ajax, redirect, 'Konfirmasi Pengembalian Permohonan', 'Pesan singkat alasan permohonan surat dikembalikan', 'Pesan singkat alasan permohonan surat dikembalikan');
            });

            $('button.preview').click(function(e) {
                e.preventDefault();
                Swal.fire({
                    customClass: {
                        popup: 'swal-lg',
                    },
                    title: 'Lihat',
                    html: `<object data="{{ $urlPratinjau }}#toolbar=0" style="width: 100%;min-height: 400px;" type="application/pdf"></object>`,
                    showCancelButton: true,
                    cancelButtonText: 'tutup',
                    showConfirmButton: false,
                })
            });

            $('button.lampiran').click(function(e) {
                e.preventDefault();
                Swal.fire({
                    customClass: {
                        popup: 'swal-lg',
                    },
                    title: 'Lihat',
                    html: `<object data="{{ route('surat_dinas_arsip.unduh', ['tipe' => 'lampiran', 'logSuratDinas' => $surat->id, 'preview' => 'true']) }}#toolbar=0" style="width: 100%;min-height: 400px;" type="application/pdf"></object>`,
                    showCancelButton: true,
                    cancelButtonText: 'tutup',
                    showConfirmButton: false,
                })
            });
        });
    </script>
@endpush
