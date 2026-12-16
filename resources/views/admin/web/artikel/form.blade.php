@extends('admin.layouts.index')
@include('admin.layouts.components.asset_validasi')
@php filemanager_authorize('artikel'); @endphp

@section('title')
    <h1>
        <h1>Form Artikel {{ $kategori['kategori'] }}</h1>
    </h1>
@endsection

@section('breadcrumb')
    <li><a href="{{ route('web.index') }}">Daftar Artikel</a></li>
    <li class="active">Form Artikel</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    <form action="{{ $form_action }}" id="validasi" method="post" accept-charset="utf-8" enctype="multipart/form-data">
    @csrf
    @if (session('spam_terdeteksi') && setting('spam_artikel_enabled') !== '0')
        @php $bolehOverrideSpam = is_super_admin() && ! is_demo_mode(); @endphp
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-warning">
                    <h4><i class="icon fa fa-warning"></i> Terdeteksi sebagai spam</h4>
                    <p>Konten terdeteksi sebagai spam ({{ session('spam_alasan') }}). Periksa kembali isian Anda.
                        @if ($bolehOverrideSpam)
                            Jika Anda yakin ini bukan spam, klik Simpan sekali lagi untuk tetap menyimpan.
                        @elseif (is_demo_mode())
                            Pada mode demo, simpan paksa tidak diizinkan. Silakan perbaiki isi artikel.
                        @else
                            Hubungi super admin jika Anda yakin ini bukan spam.
                        @endif
                    </p>
                    @if ($bolehOverrideSpam)
                        <input type="hidden" name="spam_content_hash" value="{{ session('spam_content_hash') }}">
                    @endif
                </div>
            </div>
        </div>
    @endif
    <div class="row">
        <div class="col-md-8">
            <div class="box box-info">
                <div class="box-header with-border">
                    @include('admin.layouts.components.tombol_kembali', ['url' => url('web/' . $cat), 'label' => 'Daftar Artikel'])

                    @if (($artikel['slug'] ?? null) && ($published ?? false))
                        <x-btn-button judul="Lihat Artikel" icon="fa fa-eye" slug='true' blank='true' type="bg-green" file="true" :url="$artikel['url_slug']" />
                    @endif
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label class="control-label" for="judul">Judul Artikel</label>
                        <input
                            id="judul"
                            name="judul"
                            class="form-control input-sm required strip_tags judul"
                            type="text"
                            placeholder="Judul Artikel"
                            minlength="5"
                            maxlength="200"
                            value="{{ old('judul', $artikel['judul'] ?? null) }}"
                        ></input>
                        <span class="help-block"><code>Judul artikel minimal 5 karakter dan maksimal 200 karakter</code></span>
                    </div>
                    <div class="form-group">
                        <label class="control-label" for="kode_desa">Isi Artikel</label>
                        <textarea name="isi" data-filemanager='{!! json_encode(['external_filemanager_path' => filemanager_base_url(), 'filemanager_title' => 'File Manager']) !!}' class="form-control input-sm required" style="height:350px;">{{ old('isi', $artikel['isi'] ?? null) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="box box-info collapsed-box">
                <div class="box-header with-border">
                    <h3 class="box-title">Unggah Gambar</h3>
                    <div class="box-tools">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
                    </div>
                </div>
                <div class="box-body">
                    <div class="col-sm-12">
                        <div class="form-group">
                            @if ($artikel['gambar'] ?? null)
                                <img class="profile-user-img img-responsive img-circle" src="{{ AmbilFotoArtikel($artikel['gambar'], 'kecil') }}" alt="Gambar Utama">
                                <p class="text-center"><label class="control-label"><input type="checkbox" name="gambar_hapus" value="{{ $artikel['gambar'] }}" /> Hapus Gambar</label></p>
                            @else
                                <img class="profile-user-img img-responsive img-circle" src="{{ home_noimage() }}" alt="Tidak Ada Gambar">
                            @endif
                            <label class="control-label" for="gambar">Gambar Utama</label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control" id="file_path">
                                <input type="file" class="hidden" id="file" name="gambar" accept=".gif,.jpg,.jpeg,.png,.webp">
                                <span class="input-group-btn">
                                    <button type="button" class="btn btn-info" id="file_browser"><i class="fa fa-search"></i> Browse</button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            @if ($artikel['gambar1'] ?? null)
                                <img class="profile-user-img img-responsive img-circle" src="{{ AmbilFotoArtikel($artikel['gambar1'], 'kecil') }}" alt="Gambar Utama">
                                <p class="text-center"><label class="control-label"><input type="checkbox" name="gambar1_hapus" value="{{ $artikel['gambar1'] }}" /> Hapus Gambar</label></p>
                            @else
                                <img class="profile-user-img img-responsive img-circle" src="{{ home_noimage() }}" alt="Tidak Ada Gambar">
                            @endif
                            <label class="control-label" for="gambar1">Gambar Tambahan</label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control" id="file_path1">
                                <input type="file" class="hidden" id="file1" name="gambar1" accept=".gif,.jpg,.jpeg,.png,.webp">
                                <span class="input-group-btn">
                                    <button type="button" class="btn btn-info" id="file_browser1"><i class="fa fa-search"></i> Browse</button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            @if ($artikel['gambar2'] ?? null)
                                <img class="profile-user-img img-responsive img-circle" src="{{ AmbilFotoArtikel($artikel['gambar2'], 'kecil') }}" alt="Gambar Utama">
                                <p class="text-center"><label class="control-label"><input type="checkbox" name="gambar2_hapus" value="{{ $artikel['gambar2'] }}" /> Hapus Gambar</label></p>
                            @else
                                <img class="profile-user-img img-responsive img-circle" src="{{ home_noimage() }}" alt="Tidak Ada Gambar">
                            @endif
                            <label class="control-label" for="gambar2">Gambar Tambahan</label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control" id="file_path2">
                                <input type="file" class="hidden" id="file2" name="gambar2" accept=".gif,.jpg,.jpeg,.png,.webp">
                                <span class="input-group-btn">
                                    <button type="button" class="btn btn-info" id="file_browser2"><i class="fa fa-search"></i> Browse</button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            @if ($artikel['gambar3'] ?? null)
                                <img class="profile-user-img img-responsive img-circle" src="{{ AmbilFotoArtikel($artikel['gambar3'], 'kecil') }}" alt="Gambar Utama">
                                <p class="text-center"><label class="control-label"><input type="checkbox" name="gambar3_hapus" value="{{ $artikel['gambar3'] }}" /> Hapus Gambar</label></p>
                            @else
                                <img class="profile-user-img img-responsive img-circle" src="{{ home_noimage() }}" alt="Tidak Ada Gambar">
                            @endif
                            <label class="control-label" for="gambar3">Gambar Tambahan</label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control" id="file_path3">
                                <input type="file" class="hidden" id="file3" name="gambar3" accept=".gif,.jpg,.jpeg,.png,.webp">
                                <span class="input-group-btn">
                                    <button type="button" class="btn btn-info" id="file_browser3"><i class="fa fa-search"></i> Browse</button>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if ($cat == 'agenda')
                <input type="hidden" name="id_agenda" value="{{ $artikel['id'] ?? null }}">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">Pengaturan Agenda Desa</h3>
                        <div class="box-tools">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label class="control-label" for="tgl_agenda">Tanggal Kegiatan</label>
                                <div class="input-group input-group-sm date">
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar-check-o"></i>
                                    </div>
                                    <input class="form-control input-sm pull-right tgl_jam" name="tgl_agenda" type="text" value="{{ $artikel['agenda']['tgl_agenda'] ?? null }}">
                                </div>
                                <span class="help-block"><code>(Isikan Tanggal Kegiatan)</code></span>
                                <label class="control-label" for="lokasi_kegiatan">Lokasi Kegiatan</label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-addon">
                                        <i class="fa fa-map-marker"></i>
                                    </div>
                                    <input class="form-control input-sm pull-right" name="lokasi_kegiatan" type="text" placeholder="Masukan lokasi tempat dilakukan kegiatan" value="{{ $artikel['agenda']['lokasi_kegiatan'] ?? null }}" maxlength="100">
                                </div>
                                <span class="help-block"><code>(Isikan Lokasi Tempat Dilakukan Kegiatan)</code></span>
                                <label class="control-label" for="koordinator_kegiatan">Koordinator Kegiatan</label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                    </div>
                                    <input class="form-control input-sm pull-right" name="koordinator_kegiatan" type="text" placeholder="Masukan nama koordinator" value="{{ $artikel['agenda']['koordinator_kegiatan'] ?? null }}" maxlength="50">
                                </div>
                                <span class="help-block"><code>(Isikan Koordinator Kegiatan)</code></span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Pengaturan Tampilan</h3>
                    <div class="box-tools">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    </div>
                </div>
                <div class="box-body no-padding">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label class="control-label" for="tampilan">Posisi</label>
                            <select name="tampilan" class="form-control input-sm select2">
                                @foreach ($list_tampilan as $key => $value)
                                    <option value="{{ $key }}" @selected($key == ($artikel['tampilan'] ?? null))>{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Pengaturan Lainnya</h3>
                    <div class="box-tools">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    </div>
                </div>
                <div class="box-body no-padding">
                    <div class="col-sm-12">
                        @if ($artikel['dokumen'] ?? null)
                            <div class="form-group">
                                <div class="mailbox-attachment-info bg-black">
                                    <a href="{{ asset(LOKASI_DOKUMEN . $artikel['dokumen']) }}" class="mailbox-attachment-name"><i class="fa fa-paperclip"></i> Unduh Dokumen</a>
                                </div>
                            </div>
                        @endif
                        <div class="form-group">
                            <label class="control-label" for="dokumen">Dokumen Lampiran</label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control" id="file_path4">
                                <input type="file" class="hidden" id="file4" name="dokumen" accept=".pdf">
                                <span class="input-group-btn">
                                    <button type="button" class="btn btn-info" id="file_browser4"><i class="fa fa-search"></i></button>
                                    <button type='button' class='btn btn-info btn-danger' id="hapus_file"><i class='fa fa-stop'></i></button>
                                    @if ($artikel)
                                        <input type="text" hidden="" name="hapus_lampiran" value="" id="hapus_lampiran" />
                                    @endif
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="nama_dokumen">Nama Dokumen</label>
                            <input id="link_dokumen" name="link_dokumen" class="form-control input-sm strip_tags" type="text" value="{{ e($artikel['link_dokumen'] ?? null) }}" maxlength="100">
                            <span class="help-block"><code>(Nantinya akan menjadi link unduh/download)</code></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="tgl_upload">Tanggal Posting</label>
                            <div class="input-group input-group-sm date">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input class="form-control input-sm pull-right tgl_jam" name="tgl_upload" type="text" value="{{ $artikel['tgl_upload'] ?? null }}">
                            </div>
                            <span class="help-block"><code>(Kosongkan jika ingin langsung di post, bisa digunakan untuk artikel terjadwal)</code></span>
                        </div>
                        <div class="form-group">
                            <a href="#" id="b-captcha" onclick="event.preventDefault(); document.getElementById('captcha').src = '{{ url('captcha') }}?' + Math.random();" style="color: #000000;">
                                <img id="captcha" src="{{ url('captcha') }}" alt="CAPTCHA Image" />
                            </a>
                        </div>
                        <div class="form-group captcha">
                            <input
                                name="captcha_code"
                                type="text"
                                class="form-control input-sm required"
                                maxlength="6"
                                placeholder="Masukkan kode di atas"
                                autocomplete="off"
                            />
                        </div>
                    </div>
                </div>
            </div>
            <div class="box box-info">
                <div class="box-body no-padding">
                    <div class='box-footer'>
                        <button type="reset" class="btn btn-social btn-danger btn-sm pull-left"><i class="fa fa-times"></i> Batal</button>
                        <button type='submit' class='btn btn-social btn-info btn-sm pull-right'><i class='fa fa-check'></i> Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </form>
@endsection
@include('admin.layouts.components.datetime_picker')
@push('scripts')
    <script type="text/javascript" src="{{ asset('js/tinymce-72/tinymce.min.js') }}"></script>
    <script type="text/javascript">
        tinymce.init({
            selector: 'textarea',
            height: 700,
            promotion: false,
            sandbox_iframes: false,
            theme: 'silver',
            formats: {
                menjorok: {
                    block: 'p',
                    styles: {
                        'text-indent': '30px'
                    }
                }
            },
            block_formats: 'Paragraph=p; Header 1=h1; Header 2=h2; Header 3=h3; Header 4=h4; Header 5=h5; Header 6=h6; Div=div; Preformatted=pre; Blockquote=blockquote; Menjorok=menjorok',
            style_formats_merge: true,
            plugins: [
                'advlist', 'autolink', 'link', 'image', 'lists', 'charmap', 'print', 'preview', 'hr', 'anchor', 'pagebreak',
                'searchreplace', 'wordcount', 'visualblocks', 'visualchars', 'insertdatetime', 'media', 'nonbreaking',
                'table', 'contextmenu', 'directionality', 'emoticons', 'paste', 'textcolor', 'responsivefilemanager', 'code', 'laporan_keuangan', 'penerima_bantuan', 'sotk'
            ],
            toolbar1: "undo redo | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | blocks",
            toolbar2: "| responsivefilemanager | link unlink anchor | image media | forecolor backcolor | print preview code | fontfamily fontsizeinput",
            toolbar3: "| laporan_keuangan | penerima_bantuan | sotk",
            image_advtab: true,
            external_plugins: {
                "filemanager": "{{ filemanager_asset('plugin.min.js') }}"
            },
            templates: [{
                    title: 'Test template 1',
                    content: 'Test 1'
                },
                {
                    title: 'Test template 2',
                    content: 'Test 2'
                }
            ],
            content_css: [
                '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',
                '//www.tinymce.com/css/codepen.min.css'
            ],
            skin: 'tinymce-5',
            relative_urls: false,
            remove_script_host: false
        });
    </script>
@endpush
