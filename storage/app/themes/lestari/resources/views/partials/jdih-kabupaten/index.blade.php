@extends('theme::layouts.right-sidebar')
@include('theme::commons.asset_sweetalert')

@if (theme_config('tampilan_beranda', 'modern') !== 'modern')
    {{-- The classic layout does not load lestari-modern.css, so the rules this page needs are repeated here for it. --}}
    @push('styles')
        <style>
            .contentpage .lv-filter { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 12px 16px; margin-bottom: 12px; }
            .contentpage .lv-filter__field { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
            .contentpage .lv-filter__field label { margin: 0; font-size: 12px; font-weight: 700; letter-spacing: .02em; color: var(--muted, #5c6577); }
            .contentpage .lv-filter__field select.form-control { margin: 0; }
            .contentpage .lv-filter__reset { min-height: 40px; padding: 0 14px; }
            .contentpage .lv-filter__reset:disabled { opacity: .5; cursor: not-allowed; }
            @media (max-width: 560px) {
              .contentpage .lv-filter__field { flex: 1 1 calc(50% - 8px); }
              .contentpage .lv-filter__field select.form-control { width: 100% !important; }
              .contentpage .lv-filter__reset { flex: 1 1 100%; }
            }
            .contentpage .dataTables_wrapper .lv-bilah { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 12px 24px; margin-bottom: 12px; }
            .contentpage .dataTables_wrapper .lv-bilah__filter, .contentpage .dataTables_wrapper .lv-bilah__kontrol { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 12px 20px; min-width: 0; }
            .contentpage .dataTables_wrapper .lv-bilah__filter .lv-filter { margin: 0; }
            .contentpage .dataTables_wrapper .lv-bilah .dataTables_length, .contentpage .dataTables_wrapper .lv-bilah .dataTables_filter { padding: 0; }
            .contentpage .dataTables_wrapper .lv-bilah .dataTables_length label, .contentpage .dataTables_wrapper .lv-bilah .dataTables_filter label { margin: 0; }
            @media (max-width: 760px) {
              .contentpage .dataTables_wrapper .lv-bilah, .contentpage .dataTables_wrapper .lv-bilah__kontrol { flex-direction: column; align-items: stretch; }
              .contentpage .dataTables_wrapper .lv-bilah__filter { width: 100%; }
              .contentpage .dataTables_wrapper .lv-bilah__filter .lv-filter { width: 100%; }
            }
            .contentpage .lv-status { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 700; }
            .contentpage .lv-status::before { content: ""; width: 8px; height: 8px; border-radius: 50%; background: currentColor; }
            .contentpage .lv-status--ok { color: var(--ok, #1e8e3e); }
            .contentpage .lv-status--off { color: var(--danger, #c62828); }
            .contentpage .lv-sr { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
            .contentpage .lv-tabel-dokumen .table > tbody > tr > td:nth-child(2) { white-space: normal; min-width: 260px; overflow-wrap: break-word; line-height: 1.5; }
            .contentpage .lv-pengantar { max-width: 75ch; margin-left: auto; margin-right: auto; line-height: 1.6; text-align: center; }
            .contentpage .lv-tautan-terkait { line-height: 1.6; }
            .contentpage .lv-aksi-tengah { text-align: center; }
            .contentpage .lv-tak-putus { white-space: nowrap; }
            @media (max-width: 560px) { .contentpage .lv-pengantar { text-align: left; } }
            .contentpage .lv-tautan-terkait li + li { margin-top: 4px; }
            .contentpage .lv-aksi { display: flex; flex-wrap: wrap; gap: 8px; }
            .contentpage .lv-catatan { margin-left: 8px; }
            .contentpage .lv-filter__field select.form-control { width: auto; }
            /* The modern button height (40px) is taller than the Bootstrap input-sm selects of this layout; the btn-sm height matches them. */
            .contentpage .lv-filter__reset { min-height: 0; padding: 5px 10px; }
        </style>
    @endpush
@endif

@section('content')
    @include('theme::partials.header')
    <div class="contentpage">
        <div class="margin-page">
            <div class="head-module align-center">
                <h1>{{ $title }}</h1>
            </div>
            <div class="box-body mt-20">
                <p class="mb-20 lv-pengantar">
                    JDIH (Jaringan Dokumentasi dan Informasi Hukum) memuat peraturan daerah yang berlaku di
                    <span class="lv-tak-putus">{{ $regency ?: 'kabupaten ini' }}</span>. Peraturan {{ mb_strtolower((string) setting('sebutan_desa')) }} disusun selaras dengan peraturan
                    kabupaten, sehingga peraturan di tingkat kabupaten dapat dibaca di portal JDIH kabupaten.
                </p>

                @if ($portal_url)
                    <p class="mb-20 lv-aksi-tengah">
                        <a class="btn btn-primary" href="{{ $portal_url }}" target="_blank" rel="noopener noreferrer">
                            Buka situs JDIH kabupaten
                        </a>
                        <span class="text-muted lv-catatan">Situs lain: {{ parse_url($portal_url, PHP_URL_HOST) }}</span>
                    </p>
                @elseif (! $has_source)
                    <div class="alert alert-info">
                        Alamat situs JDIH kabupaten belum diatur oleh admin desa.
                    </div>
                @endif

                @if ($has_source)
                    <div class="alert alert-warning" id="jdih-error" hidden>
                        Daftar dokumen dari kabupaten belum dapat dimuat saat ini. Silakan coba lagi nanti{{ $portal_url ? ' atau buka situs JDIH kabupaten melalui tombol di atas' : '' }}.
                    </div>

                    <div class="headborder flex-center mb-20">
                        <h2>Daftar Dokumen Hukum</h2>
                    </div>

                    <div class="lv-filter" role="group" aria-label="Saring dokumen hukum">
                        <div class="lv-filter__field">
                            <label for="list_tahun">Tahun</label>
                            <select class="form-control input-sm" id="list_tahun" name="tahun">
                                <option selected value="">Semua</option>
                            </select>
                        </div>
                        <div class="lv-filter__field">
                            <label for="list_jenis">Jenis</label>
                            <select class="form-control input-sm" id="list_jenis" name="jenis">
                                <option selected value="">Semua</option>
                            </select>
                        </div>
                        <button type="button" class="btn btn-default btn-sm lv-filter__reset" id="reset-filter" disabled>
                            <i class="fa fa-undo" aria-hidden="true"></i> Reset
                        </button>
                    </div>

                    <div class="lv-tabel-dokumen">
                        <table class="table table-striped table-bordered" id="jdihTable">
                            <caption class="lv-sr">Daftar dokumen hukum {{ $regency }}</caption>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul Dokumen</th>
                                    <th>Jenis</th>
                                    <th>Nomor</th>
                                    <th>Tahun</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>

                    <p class="text-muted small mb-20" id="jdih-source" hidden></p>
                @endif

                <ul class="lv-tautan-terkait">
                    <li>
                        Peraturan yang ditetapkan oleh {{ ucwords((string) setting('sebutan_desa')) }} ini ada di
                        <a href="{{ url('peraturan-desa') }}">halaman Produk Hukum</a>.
                    </li>
                    <li>
                        Portal nasional:
                        <a href="{{ $jdihn_url }}" target="_blank" rel="noopener noreferrer">JDIHN (jdihn.go.id)</a>.
                    </li>
                </ul>
            </div>
        </div>
        @include('theme::partials.modulepage')
        @include('theme::partials.footer')
    </div>
@endsection

@if ($has_source)
    @push('scripts')
        <script>
            $(document).ready(function() {
                // Source data is placed into HTML strings, so it is always escaped.
                var esc = function (s) {
                    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
                        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
                    });
                };
                // An empty value is shown as a dash, never as "null".
                var text = function (s) { return esc(s) || '–'; };
                var status = function (s) {
                    if (/^berlaku$/i.test(s)) { return '<span class="lv-status lv-status--ok">' + esc(s) + '</span>'; }
                    if (/tidak berlaku|dicabut/i.test(s)) { return '<span class="lv-status lv-status--off">' + esc(s) + '</span>'; }
                    return text(s);
                };

                // Fills a filter with the values the API reports, so the page renders without waiting for the remote file.
                var loadOptions = function(url, select, attribute) {
                    $.getJSON(url, function(json) {
                        $.each(json.data, function(i, item) {
                            $(select).append($('<option>', { value: item.attributes[attribute], text: item.attributes[attribute] }));
                        });
                    });
                };
                loadOptions(@json(route('api.jdih-kabupaten.tahun')), '#list_tahun', 'tahun');
                loadOptions(@json(route('api.jdih-kabupaten.jenis')), '#list_jenis', 'jenis');

                var showSource = function(source) {
                    if (!source || !source.host) { return; }
                    var updated = source.updated_at ? new Date(source.updated_at) : null;
                    var text = 'Sumber: ' + source.host;
                    if (updated && !isNaN(updated)) {
                        text += ', diperbarui ' + updated.toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'short' });
                    }
                    $('#jdih-source').text(text + '.').prop('hidden', false);
                };

                // The filters, Reset, page length and search share one bar so that only the table scrolls on phones.
                // The filters are moved into that bar once DataTables has built its layout.
                $('#jdihTable').on('preInit.dt', function() { $('.lv-bilah__filter').append($('.lv-filter')); });

                var jdihTable = $('#jdihTable').DataTable({
                    dom: "<'lv-bilah'<'lv-bilah__filter'><'lv-bilah__kontrol'lf>><'table-responsive'rt><'row'<'col-sm-5'i><'col-sm-7'p>>",
                    processing: true,
                    serverSide: true,
                    autoWidth: false,
                    ordering: true,
                    order: [],
                    ajax: {
                        url: @json(route('api.jdih-kabupaten')),
                        type: 'GET',
                        data: function(row) {
                            var order = row.order && row.order.length ? row.order[0] : null;
                            var sortName = order ? row.columns[order.column].name : '';
                            var params = {
                                'page[size]': row.length,
                                'page[number]': Math.floor(row.start / row.length) + 1,
                                'filter[search]': row.search.value
                            };

                            if (sortName) {
                                params.sort = (order.dir === 'asc' ? '' : '-') + sortName;
                            }
                            if ($('#list_tahun').val()) {
                                params['filter[tahun]'] = $('#list_tahun').val();
                            }
                            if ($('#list_jenis').val()) {
                                params['filter[jenis]'] = $('#list_jenis').val();
                            }

                            return params;
                        },
                        dataSrc: function(json) {
                            json.recordsTotal = json.meta.pagination.total;
                            json.recordsFiltered = json.meta.pagination.total;
                            showSource(json.meta.source);
                            return json.data;
                        },
                        error: function() {
                            $('#jdih-error').prop('hidden', false);
                            // This handler replaces the DataTables default, so the loading state and the controls that cannot
                            // work without data are hidden here.
                            $('#jdihTable_processing').hide();
                            $('#jdihTable_wrapper').hide();
                        }
                    },
                    language: {
                        processing: 'Memuat data...',
                        zeroRecords: 'Tidak ada dokumen yang cocok. Ubah kata kunci atau pilihan filter, atau klik Reset.',
                        emptyTable: 'Belum ada dokumen dari kabupaten.'
                    },
                    columns: [{
                            data: null,
                            searchable: false,
                            orderable: false,
                            className: 'text-center text-nowrap'
                        },
                        { data: 'attributes.judul', name: 'judul', render: function(data) { return text(data); } },
                        { data: 'attributes.jenis', name: 'jenis', className: 'text-nowrap', render: function(data) { return text(data); } },
                        { data: 'attributes.nomor', name: 'nomor', className: 'text-nowrap', render: function(data) { return text(data); } },
                        { data: 'attributes.tahun', name: 'tahun', className: 'text-center text-nowrap', render: function(data) { return text(data); } },
                        { data: 'attributes.status', orderable: false, className: 'text-nowrap', render: function(data) { return status(data); } },
                        {
                            data: null,
                            searchable: false,
                            orderable: false,
                            className: 'text-nowrap',
                            render: function(data, type, row) {
                                var actions = $('<span>', { 'class': 'lv-aksi' });
                                if (row.attributes.unduh) {
                                    actions.append($('<a>', { 'class': 'btn btn-primary btn-sm', href: row.attributes.unduh, target: '_blank', rel: 'noopener noreferrer', 'aria-label': 'Unduh ' + row.attributes.judul })
                                        .append('<i class="fa fa-download" aria-hidden="true"></i> Unduh'));
                                }
                                if (row.attributes.detail) {
                                    actions.append($('<a>', { 'class': 'btn btn-default btn-sm', href: row.attributes.detail, target: '_blank', rel: 'noopener noreferrer', 'aria-label': 'Rincian ' + row.attributes.judul })
                                        .text('Rincian'));
                                }
                                return actions.children().length ? actions[0].outerHTML : '–';
                            }
                        }
                    ],
                    drawCallback: function() {
                        var api = this.api();
                        api.column(0, { search: 'applied', order: 'applied' }).nodes().each(function(cell, i) {
                            cell.innerHTML = api.page.info().start + i + 1;
                        });
                    }
                });

                $(document).on('change', '#list_tahun, #list_jenis', function() {
                    jdihTable.ajax.reload();
                });

                // Reset is enabled only when there is something to restore: a filter, the search or the sort order.
                var updateReset = function() {
                    var changed = !!$('#list_tahun').val() || !!$('#list_jenis').val() || !!jdihTable.search() || jdihTable.order().length > 0;
                    $('#reset-filter').prop('disabled', !changed);
                };
                jdihTable.on('draw', updateReset);
                // anti-csrf.js re-enables the clicked button after every $.ajax call, so the state is applied again afterwards.
                $(document).ajaxComplete(function() { setTimeout(updateReset, 0); });

                $('#reset-filter').on('click', function() {
                    // anti-csrf.js disables the focused button during $.ajax and enables it again afterwards. Focus moves to the first
                    // filter beforehand so Reset is not overwritten and keyboard users do not lose their place when Reset gets disabled.
                    $('#list_tahun').trigger('focus');
                    $('#list_tahun, #list_jenis').val('');
                    jdihTable.search('').order([]).draw();
                    updateReset();
                });
            });
        </script>
    @endpush
@endif
