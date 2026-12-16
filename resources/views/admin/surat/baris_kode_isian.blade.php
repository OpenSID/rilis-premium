<div class="form-group" data-kategori="{{ $keyname ?? '' }}">
    <label for="{{ str_replace(['[form_', ']'], '', $groupLabel[0]->kode) }}" class="col-sm-3 control-label">{{ $label }}</label>
    <div class="col-sm-9 row">
        @foreach ($groupLabel as $item)
            @php
                // $nama = isset($keyname) ? underscore($item->nama, true, true) . '_' . $keyname : underscore($item->nama, true, true);
                $nama = str_replace(['[form_', ']'], '', $item->kode);
                $atribut = (string) ($item->atribut ?? '');
                $wajib = $item->required ?? false;
                $class = buat_class($atribut, '', $wajib);
                $widthClass = ($item->kolom ?? null) ? 'col-sm-' . $item->kolom : 'col-sm-12';
                $dataKaitkan = strlen($item->kaitkan_kode ?? '') > 10 ? "data-kaitkan='" . $item->kaitkan_kode . "'" : '';
            @endphp
            @if (($item->tipe ?? null) =='select-manual')
                <div class="{{ $widthClass }}">
                    <select name="{{ $nama }}" {!! $class !!} {!! $dataKaitkan !!}>
                        <option value="">-- {{ $item->deskripsi ?? '' }} --</option>
                        @foreach ($item->pilihan as $key => $pilih)
                            <option @selected(old($nama, $periksa?->isian_form[$nama] ?? '') == $pilih) value="{{ $pilih }}">{{ $pilih }}</option>
                        @endforeach
                    </select>
                </div>
            @elseif (($item->tipe ?? null) =='select-otomatis')
                <div class="{{ $widthClass }}">
                    <select name="{{ $nama }}" {!! $class !!} placeholder="{{ $item->deskripsi ?? '' }}">
                        <option value="">-- {{ $item->deskripsi ?? '' }} --</option>
                        @foreach (ref($item->refrensi) as $key => $pilih)
                            <option @selected(old($nama, $periksa?->isian_form[$nama] ?? '') == $pilih->nama) value="{{ $pilih->nama }}">{{ $pilih->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @elseif (($item->tipe ?? null) =='textarea')
                <div class="{{ $widthClass }}">
                    <textarea name="{{ $nama }}" {!! $class !!} placeholder="{{ $item->deskripsi ?? '' }}">{{ old($nama, $periksa?->isian_form[$nama] ?? '') }}</textarea>
                </div>
            @elseif (($item->tipe ?? null) =='date' || ($item->tipe ?? null) =='hari' || ($item->tipe ?? null) =='hari-tanggal')
                <div class="{{ $widthClass }}">
                    <div class="input-group input-group-sm date">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <input type="text" @if (strpos($atribut, 'datepicker') !== false) {!! buat_class($atribut, 'form-control input-sm', $wajib) !!} @else {!! buat_class($atribut, 'form-control input-sm tgl', $wajib) !!} @endif name="{{ $nama }}" placeholder="{{ $item->deskripsi ?? '' }}" value="{{ old($nama, $periksa?->isian_form[$nama] ?? '') }}" />
                    </div>
                </div>
            @elseif (($item->tipe ?? null) =='time')
                <div class="{{ $widthClass }}">
                    <div class="input-group input-group-sm date">
                        <div class="input-group-addon">
                            <i class="fa fa-clock-o"></i>
                        </div>
                        <input type="text" {!! buat_class($atribut, 'form-control input-sm jam', $wajib) !!} name="{{ $nama }}" placeholder="{{ $item->deskripsi ?? '' }}" value="{{ old($nama, $periksa?->isian_form[$nama] ?? '') }}" />
                    </div>
                </div>
            @elseif (($item->tipe ?? null) =='datetime')
                <div class="{{ $widthClass }}">
                    <div class="input-group input-group-sm date">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <input type="text" {!! buat_class($atribut, 'form-control input-sm tgl_jam', $wajib) !!} name="{{ $nama }}" placeholder="{{ $item->deskripsi ?? '' }}" value="{{ old($nama, $periksa?->isian_form[$nama] ?? '') }}" />
                    </div>
                </div>
            @else
                <div class="{{ $widthClass }}" {!! count($groupLabel) > 2 ? 'style="margin-bottom: 10px"' : '' !!}>
                    <input type="{{ $item->tipe ?? 'text' }}" {!! $class !!} name="{{ $nama }}" placeholder="{{ $item->deskripsi ?? '' }}" value="{{ old($nama, $periksa?->isian_form[$nama] ?? '') }}" />
                </div>
            @endif
        @endforeach
    </div>
</div>
