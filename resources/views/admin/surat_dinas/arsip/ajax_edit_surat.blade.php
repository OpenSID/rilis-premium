@if (isset($pesan_tolak))
    <div class="modal-body">
        <div class="alert alert-danger">
            <i class="fa fa-exclamation-triangle"></i> {{ $pesan_tolak }}
        </div>
    </div>
    <div class="modal-footer">
        {!! batal() !!}
    </div>
@else
    <form id="validasi" action="{{ $form_action }}" method="POST">
        @csrf
        <div class="modal-body">
            <div class="form-group">
                <label for="alasan">Alasan</label>
                <textarea class="form-control input-sm required" placeholder="alasan" name="alasan" rows="5">{{ old('alasan') }}</textarea>
            </div>
        </div>
        <div class="modal-footer">
            {!! batal() !!}
            <button type="submit" class="btn btn-social btn-info btn-sm" id="ok"><i class='fa fa-check'></i> Simpan</button>
        </div>
    </form>

    @include('admin.layouts.components.form_modal_validasi')
@endif
