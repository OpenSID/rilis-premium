@push('scripts')
    <script type="text/javascript">
        // jQuery does not expose a blob response on its jqXHR, so the request keeps the native one. Use as the ajax `xhr` option.
        function capturePdfXhr() {
            this.nativeXhr = new XMLHttpRequest();

            return this.nativeXhr;
        }

        // The PDF requests ask for a blob and HTTP/2 has no reason phrase, so the message is read from the JSON body.
        function showPdfError(nativeXhr, title) {
            var show = function(message) {
                Swal.fire({
                    title: title,
                    icon: 'error',
                    text: message || 'Terjadi kesalahan pada server. Silakan coba lagi atau hubungi administrator.',
                });
            };
            var body = nativeXhr ? nativeXhr.response : null;

            if (!(body instanceof Blob)) {
                show('');

                return;
            }

            body.text().then(function(text) {
                var json = JSON.parse(text);
                show(json.statusText || json.message);
            }).catch(function() {
                show('');
            });
        }

        // A draft keeps only the part between the separators, so saving without them would drop the letter body.
        function saveDraft(url) {
            var separators = tinymce.get('editor').dom.select('img.mce-pagebreak').filter(function(item) {
                return !item.closest('.new-break');
            });

            if (separators.length < 2) {
                Swal.fire({
                    title: 'Konsep belum disimpan',
                    icon: 'error',
                    text: @json((new \App\Exceptions\MissingPageSeparatorException())->getMessage()),
                });

                return;
            }

            formAction('validasi', url);
        }
    </script>
@endpush
