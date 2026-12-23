@push('css')
    <style>
        #form-pengumuman .modal-body {
            height: auto;
        }

        #checkbox_pengumuman {
            font-weight: bolder;
            margin-top: 10px;
        }
    </style>
@endpush
<form id="form-pengumuman" method="POST">
@csrf
<input type="hidden" name="notifikasi" value="1">
<input type="hidden" name="kode" value="{{ $kode }}">
<input type="hidden" id="jenis" value="{{ $jenis }}">
<div class="modal fade" id="pengumuman" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header btn-info">
                <h4 class="modal-title" id="myModalLabel">{!! $judul !!}</h4>
            </div>
            <div class="modal-body">
                <div id="pesan_gagal" class="alert alert-danger" role="alert" style="display: none;"></div>
                <div id="isi">

                    {!! $isi !!}

                    @if ($jenis == 'pengumuman')
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" id="checkbox_pengumuman" name="non_aktifkan" value="non_aktifkan"></input>&nbsp;Jangan tampilkan lagi
                            </label>
                        </div>
                    @endif

                </div>
                <center>
                    <div id="indikator" class="text-center">
                        <img src="{{ asset('images/loading.gif') }}">
                    </div>
                </center>
            </div>
            <div class="modal-footer" id="m_footer">
                @if ($jenis == 'pengumuman')
                    <button type="reset" data-dismiss="modal" id="btnSetuju" class="btn btn-social btn-warning btn-sm"><i class="fa fa-sign-out"></i> OK</button>
                @else
                    <button type="reset" data-dismiss="modal" id="btnTidak" class="btn btn-social btn-danger btn-sm pull-left"><i class="fa fa-sign-out"></i> Tidak</button>
                    <button type="submit" id="btnSetuju" class="btn btn-social btn-warning btn-sm"><i class="fa fa-check"></i> Setuju</button>
                @endif
            </div>
        </div>
    </div>
</div>
</form>

@push('scripts')
    <script>
        $('document').ready(function() {
            $('#pengumuman').modal({
                backdrop: 'static',
                keyboard: false
            });
            $('#indikator').hide();
        });

        // The agreement text links to the EULA modal. Bootstrap 3 removes body.modal-open when any modal closes,
        // which would leave the agreement modal that is still open unable to scroll.
        $('#modal-eula').on('hidden.bs.modal', function() {
            if ($('#pengumuman').hasClass('in')) {
                $('body').addClass('modal-open');
            }
        });

        function tampilkanProses(proses) {
            $('#isi').toggle(! proses);
            $('#m_footer').toggle(! proses);
            $('#indikator').toggle(proses);
            $('#btnSetuju, #btnTidak').prop('disabled', proses);
        }

        function kirimPengumuman(link) {
            $('#pesan_gagal').hide();
            tampilkanProses(true);

            $.ajax({
                type: "POST",
                url: link,
                data: $('#form-pengumuman').serialize(),
                timeout: 30000,
                success: function() {
                    $('#indikator').hide();
                    $('#pengumuman').modal('hide');
                },
                error: function(xhr) {
                    // 401 and 419: the session or token on this page is stale, so a retry cannot succeed.
                    var pesan = [401, 419].includes(xhr.status) ?
                        'Sesi Anda telah berakhir sehingga pilihan Anda belum tersimpan. Silakan muat ulang halaman.' :
                        'Pilihan Anda belum tersimpan karena server tidak dapat dihubungi atau terjadi kesalahan. Silakan coba lagi.';

                    tampilkanProses(false);
                    $('#pesan_gagal').text(pesan).show();
                }
            });
        }

        $('#btnSetuju').on('click', function() {
            kirimPengumuman(`{{ url($aksi_ya) }}`);

            return false;
        });

        // Refusing an agreement that ends in leaving the application submits the logout form.
        // Other actions change data, so they are sent through an AJAX POST.
        $('#btnTidak').on('click', function() {
            var link = "{{ url($aksi_tidak) }}";
            if ($('#jenis').val() == 'persetujuan' && @json($aksi_tidak === 'siteman/logout')) {
                // Logout is served by Laravel, so its token is written here even on CodeIgniter pages.
                $('<form method="POST" style="display:none"></form>')
                    .attr('action', link)
                    .append($('<input type="hidden" name="_token">').val('{{ csrf_token() }}'))
                    .appendTo('body')
                    .trigger('submit');

                return false;
            }

            kirimPengumuman(link);

            return false;
        });
    </script>
@endpush
