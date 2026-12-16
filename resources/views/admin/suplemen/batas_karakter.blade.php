{{-- Shows the limit and a live counter under the Keterangan textarea; warns when the limit is reached or a paste was cut. --}}
<p class="help-block" id="batas-keterangan" style="margin-bottom:0;">
    <span id="hitung-keterangan">0</span>/{{ $max }} karakter<span id="peringatan-keterangan" class="text-danger" style="display:none;"></span>
</p>
@push('scripts')
    <script>
        $(function() {
            const max = {{ (int) $max }};
            const $isi = $('textarea[name="keterangan"]');
            const $hitung = $('#hitung-keterangan');
            const $peringatan = $('#peringatan-keterangan');

            function perbarui(terpotong) {
                const panjang = $isi.val().length;
                $hitung.text(panjang);
                if (terpotong) {
                    $peringatan.text(' - teks yang ditempel melebihi batas dan dipotong').show();
                } else if (panjang >= max) {
                    $peringatan.text(' - batas maksimal tercapai').show();
                } else {
                    $peringatan.hide();
                }
            }

            $isi.on('input', function() {
                perbarui(false);
            }).on('paste', function(e) {
                const tempel = ((e.originalEvent.clipboardData || window.clipboardData).getData('text') || '');
                const sisa = max - $isi.val().length + ($isi[0].selectionEnd - $isi[0].selectionStart);
                setTimeout(function() {
                    perbarui(tempel.length > sisa);
                }, 0);
            });
            perbarui(false);
        });
    </script>
@endpush
