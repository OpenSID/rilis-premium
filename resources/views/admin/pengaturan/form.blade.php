@foreach ($list_setting as $key => $pengaturan)
    @if (in_array($pengaturan->kategori, $pengaturan_kategori ?? []))
        @php
            $value = $pengaturan->toComponentData();
            $componentView = view()->exists("admin.pengaturan.components.{$value['type']}")
                ? "admin.pengaturan.components.{$value['type']}"
                : "admin.pengaturan.components.input-text";
            $requiredIfAttr = !empty($value['required_if']) ? "data-required-if='" . json_encode($value['required_if']) . "'" : '';
        @endphp
        <div class="form-group" id="form_{{ $pengaturan->key }}" {!! $requiredIfAttr !!}>
            <label class="col-sm-12 col-md-3" for="{{ $pengaturan->key }}">{{ SebutanDesa($pengaturan->judul) }}</label>
            <div class="col-sm-12 col-md-4">
                @include($componentView, ['value' => $value, 'pengaturan' => $pengaturan])
            </div>
            <label class="col-sm-12 col-md-5 pull-left" for="{{ $pengaturan->key }}">{!! SebutanDesa($pengaturan->keterangan) !!}</label>
        </div>
    @endif
@endforeach

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            // Toggle visibilitas password untuk komponen input-password.
            $(document)
                .off('click', '.show-hide-password')
                .on('click', '.show-hide-password', function() {
                    const $toggle = $(this);
                    const $input = $toggle.closest('.input-group').find('input').first();
                    const $icon = $toggle.find('i').first();

                    if ($input.length === 0) {
                        return;
                    }

                    const isPassword = $input.attr('type') === 'password';
                    $input.attr('type', isPassword ? 'text' : 'password');

                    if ($icon.length > 0) {
                        $icon.toggleClass('fa-eye', isPassword);
                        $icon.toggleClass('fa-eye-slash', !isPassword);
                    }
                })
                .off('click', '[id^="file_browser"]')
                .on('click', '[id^="file_browser"]', function() {
                    const $group = $(this).closest('.input-group');
                    $group.find('input[type="file"]').trigger('click');
                })
                .off('change', '.input-group input[type="file"]')
                .on('change', '.input-group input[type="file"]', function() {
                    const $fileInput = $(this);
                    const $group = $fileInput.closest('.input-group');
                    const fileName = $fileInput.val().split('\\').pop();
                    $group.find('input[type="text"]').val(fileName);
                });

            // Generic handler untuk required_if
            $('[data-required-if]').each(function() {
                const $formGroup = $(this);
                const config = $formGroup.data('required-if');

                if (!config || !config.field || config.value === undefined) {
                    return;
                }

                // Coba selector langsung (#key), fallback ke #input_key untuk jenis input-text/number/url
                let $triggerField = $(`#${config.field}`);

                if ($triggerField.length === 0) {
                    $triggerField = $(`#input_${config.field}`);
                }

                if ($triggerField.length === 0) {
                    return;
                }

                const $targetInput = $formGroup.find('input, select, textarea').first();

                function toggleRequired() {
                    const currentValue = $triggerField.val();
                    // Jika form group trigger sedang hidden (karena required_if chain), ikut hidden
                    const triggerGroupHidden = $triggerField.closest('.form-group').is(':hidden');
                    const matched = !triggerGroupHidden && String(config.value) == String(currentValue);

                    if ($targetInput.data('disabled-while-hidden')) {
                        $targetInput.prop('disabled', false).removeData('disabled-while-hidden');
                    }

                    if (matched) {
                        $formGroup.show();
                        const hasExistingPassword = $targetInput.data('password') == 1;
                        if (!config.optional && !hasExistingPassword) {
                            $targetInput.addClass('required');
                        } else {
                            $targetInput.removeClass('required');
                        }
                    } else {
                        $formGroup.hide();
                        $targetInput.removeClass('required');

                        // The browser refuses to submit an invalid hidden field without showing a message,
                        // so the field is left out of the submission and its saved value is kept.
                        if ($targetInput.length && !$targetInput[0].checkValidity()) {
                            $targetInput.prop('disabled', true).data('disabled-while-hidden', true);
                        }
                    }

                    // Propagasi ke field yang mungkin bergantung pada field ini (chaining)
                    $targetInput.trigger('change');
                }

                // Initial state
                toggleRequired();

                // Listen for changes
                $triggerField.on('select2:select change', function() {
                    toggleRequired();
                });
            });
        });
    </script>
@endpush
