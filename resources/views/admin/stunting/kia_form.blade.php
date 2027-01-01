@include('admin.layouts.components.datetime_picker')
@include('admin.layouts.components.asset_validasi')

@extends('admin.layouts.index')

@section('title')
    <h1>
        Stunting
        <small> {{ $action }} Data Kesehatan Ibu dan Anak</small>
    </h1>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stunting.kia') }}">Kesehatan Ibu dan Anak</a></li>
    <li class="active">{{ $action }} Data</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    @include('admin.stunting.widget')

    <div class="row">
        @include('admin.stunting.navigasi')

        <div class="col-md-9 col-lg-9">
            <div class="box box-info">
                <div class="box-header with-border">
                    @include('admin.layouts.components.tombol_kembali', ['url' => route('stunting.kia'), 'label' => 'Kesehatan Ibu dan Anak'])

                </div>
                <form action="{{ $formAction }}" method="POST" class="form-horizontal" id="validasi" {!! $kia->id ? 'data-is-update="true"' : '' !!}>
                @csrf
                <div class="box-body">
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Nomor KIA</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-sm required" name="no_kia" placeholder="Masukkan nomor KIA" value="{{ old('no_kia', $kia->no_kia) }}" />
                            <input type="text" class="form-control input-sm" name="no_kia_lama" placeholder="Masukkan nomor KIA" style="display: none" value="{{ old('no_kia_lama', $kia->no_kia) }}" />
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Nama Ibu</label>
                        <div class="col-sm-9">
                            <select class="form-control required input-sm select2" id="ibu" name="id_ibu" style="width:100%;" data-placeholder="-- Cari NIK / Nama Ibu --">
                                <option value="">-- Cari NIK / Nama Ibu --</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Nama Anak</label>
                        <div class="col-sm-9">
                            <select class="form-control input-sm select2" id="anak" name="id_anak" style="width:100%;" {{ $kia->ibu_id == null ? 'disabled' : '' }}>
                                <option value="">-- Cari NIK / Nama Anak --</option>
                                @foreach ($anak as $data)
                                    @if ($data)
                                        <option value="{{ $data->id }}" @selected(old('id_anak', $kia->anak_id) == $data->id)>NIK :
                                            {{ $data->nik . ' - ' . $data->nama }}</option>
                                    @endif
                                @endforeach
                                {{-- A stored child that cannot be read (for example outside the operator's area) must still be submitted, without showing the identity. --}}
                                @if ($kia->anak_id && ! $anak->contains('id', $kia->anak_id))
                                    <option value="{{ $kia->anak_id }}" @selected(old('id_anak', $kia->anak_id) == $kia->anak_id)>Anak tersimpan (data tidak dapat ditampilkan)</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Hari Perkiraan Lahir</label>
                        <div class="col-sm-9">
                            <input
                                type="text"
                                {{ $kia->anak_id == null ? '' : 'disabled' }}
                                class="form-control input-sm datepicker"
                                id="perkiraan_lahir"
                                name="perkiraan_lahir"
                                placeholder="Masukkan hari perkiraan lahir"
                                value="{{ old('perkiraan_lahir', $kia->hari_perkiraan_lahir) }}"
                            />
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    {!! batal() !!}
                    <button type="submit" class="btn btn-social btn-info btn-sm pull-right"><i class="fa fa-check"></i>
                        Simpan</button>
                </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $('#ibu').select2({
            ajax: {
                url: "{{ route('stunting.getIbu') }}",
                dataType: 'json',
                data: function(params) {
                    return {
                        q: params.term || '',
                        page: params.page || 1,
                    };
                },
                cache: true
            },
            placeholder: function() {
                $(this).data('placeholder');
            },
            minimumInputLength: 0,
            allowClear: true,
            escapeMarkup: function(markup) {
                return markup;
            },
        });

        var idIbu = "{{ $kia->ibu_id }}";
        if (idIbu != undefined) {
            var txtIbu = "{{ $ibu_text }}";
            var data = {
                id: idIbu,
                text: txtIbu
            }
            console.log(data);
            var $select = $('#ibu');
            var option = new Option(data.text, data.id, true, true);
            $select.append(option).trigger('change');

            $select.trigger({
                type: 'select2:select',
                params: {
                    data: data
                }
            });
        }

        $('#anak').on('change', function() {
            if (this.value == "") {
                $('#perkiraan_lahir').prop("disabled", false);
            } else {
                $('#perkiraan_lahir').prop("disabled", true);
            }
        });

        $("#anak").select2();

        $(function() {
            $('#ibu').on('change', function() {
                var ibu = $(this).val();
                if (ibu) {
                    $.ajax({
                        url: "{{ route('stunting.getAnak') }}",
                        method: 'POST',
                        data: {
                            ibu: ibu,
                        },
                        success: function(data) {
                            $('#anak').empty();
                            if (Object.keys(data).length === 0) {
                                $('#anak').prop('disabled', true);
                            } else {
                                $('#anak').prop('disabled', false);
                                $('#anak').append($('<option>', {
                                    value: '',
                                    text: '-- Cari NIK / Nama Anak --'
                                }));
                                $.each(data, function(key, value) {
                                    $('#anak').append($('<option>', {
                                        value: value.id,
                                        text: 'NIK: ' + value.nik + ' - ' + value.nama
                                    }));
                                });
                            }
                            // The child list was rebuilt without a selection, so the
                            // estimated birth date field must follow it again.
                            $('#anak').trigger('change');
                        }
                    });
                } else {
                    $('#anak').empty();
                    $('#anak').prop('disabled', true);
                    $('#anak').trigger('change');
                }
            });
        });
    </script>
@endpush
