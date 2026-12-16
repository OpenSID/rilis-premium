@extends('admin.layouts.index')

@push('css')
    <style>
        .radius {
            border-radius: 5px;
        }

        .small-box {
            border-radius: 5px;
            padding-bottom: 27px;
            overflow: hidden;
        }

        .small-box .icon {
            top: 5px;
            font-size: 70px;
        }

        .small-box:hover .icon {
            font-size: 70px;
        }

        .small-box:hover {
            transform: scale(1.01);
            transition: 0.3s;
        }
    </style>
@endpush

@section('title')
    <h1>
        Status Indeks Desa
    </h1>
@endsection

@section('breadcrumb')
    <li class="active">Status Indeks Desa</li>
@endsection

@section('content')

    @include('admin.layouts.components.notifikasi')

    @include('admin.status_desa.navigasi')

    @php
        $galat = $indeks['error_msg'] ?? null;
    @endphp

    <div class="box box-info">
        <div class="box-header with-border">
            <form action="{{ route('status_desa.index_post') }}" method="POST" class="form-inline" id="mainform" name="mainform">
                @csrf
                <label for="tahun">Tahun </label>
                <select class="form-control input-sm" name="tahun" onchange="$('#mainform').submit()">
                    <option value="" disabled>Pilih Tahun</option>
                    @foreach ([...\App\Services\IndeksDesaService::daftarTahun(), ...\App\Models\SettingAplikasi::tahunIdm()] as $thn)
                        <option value="{{ $thn }}" @selected($tahun === $thn)>{{ $thn }}</option>
                    @endforeach
                </select>
                @if (can('u'))
                    <a class="btn btn-social btn-success btn-sm visible-xs-block visible-sm-inline-block visible-md-inline-block visible-lg-inline-block" title="Perbarui" href="#" onclick="submitPostRequest('{{ route('status_desa.perbarui_idm', $tahun) }}', 'POST'); return false;"><i
                            class="fa fa-refresh"
                        ></i>Perbarui</a>
                    @if (empty($galat))
                        <a class="btn btn-social btn-info btn-sm visible-xs-block visible-sm-inline-block visible-md-inline-block visible-lg-inline-block" title="Simpan" href="#" onclick="submitPostRequest('{{ route('status_desa.simpan', $tahun) }}', 'POST'); return false;"><i
                                class="fa fa-check-circle"
                            ></i>Simpan</a>
                    @endif
                @endif
            </form>
        </div>
        <div class="box-body">
            @if ($galat)
                <div class="alert alert-danger">
                    {{ $galat }}
                </div>
            @else
                @php
                    $pembanding = $indeks['pembanding'] ?? null;
                @endphp
                <div class="row">
                    <div class="col-lg-3 col-xs-6">
                        <div class="small-box bg-aqua">
                            <div class="inner">
                                <h3>{{ number_format($indeks['nilai'], 2, ',', '.') }}</h3>
                                <p>NILAI INDEKS DESA (0 - 100)</p>
                            </div>
                            <div class="icon"><i class="fa fa-line-chart"></i></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-xs-6">
                        <div class="small-box bg-yellow">
                            <div class="inner">
                                <h3>{{ $indeks['status'] }}</h3>
                                <p>STATUS DESA</p>
                            </div>
                            <div class="icon"><i class="fa fa-heartbeat"></i></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-xs-6">
                        <div class="small-box bg-green">
                            <div class="inner">
                                <h3>{{ $indeks['skor_total'] }} <small style="color: #fff">dari {{ $indeks['maks_total'] }}</small></h3>
                                <p>TOTAL SKOR DIMENSI</p>
                            </div>
                            <div class="icon"><i class="fa fa-bar-chart"></i></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-xs-6">
                        <div class="small-box bg-red">
                            <div class="inner">
                                @if ($pembanding)
                                    <h3>{{ $pembanding['selisih'] > 0 ? '+' : '' }}{{ number_format($pembanding['selisih'], 2, ',', '.') }}</h3>
                                    <p>PERUBAHAN DARI {{ $pembanding['tahun'] }} ({{ number_format($pembanding['nilai'], 2, ',', '.') }}, {{ $pembanding['status'] }})</p>
                                @else
                                    <h3>-</h3>
                                    <p>PERUBAHAN DARI TAHUN SEBELUMNYA</p>
                                @endif
                            </div>
                            <div class="icon"><i class="fa fa-exchange"></i></div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped dataTable table-hover">
                                <tbody>
                                    <tr>
                                        <td width="20%">Kode Desa</td>
                                        <td width="1%">:</td>
                                        <td>{{ $indeks['kode_desa'] }}</td>
                                    </tr>
                                    <tr>
                                        <td>Desa</td>
                                        <td>:</td>
                                        <td>{{ $indeks['nama_desa'] }}</td>
                                    </tr>
                                    <tr>
                                        <td>Kecamatan</td>
                                        <td>:</td>
                                        <td>{{ $indeks['nama_kec'] }}</td>
                                    </tr>
                                    <tr>
                                        <td>Kabupaten</td>
                                        <td>:</td>
                                        <td>{{ $indeks['nama_kab'] }}</td>
                                    </tr>
                                    <tr>
                                        <td>Dasar Penetapan</td>
                                        <td>:</td>
                                        <td>{{ $indeks['sumber'] ?? '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <h4>Rincian Skor per Dimensi</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped dataTable table-hover">
                        <thead class="bg-gray disabled color-palette">
                            <tr>
                                <th class="padat">NO</th>
                                <th>DIMENSI</th>
                                <th class="padat">SKOR</th>
                                <th class="padat">MAKSIMUM</th>
                                <th style="min-width: 220px">CAPAIAN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($indeks['dimensi'] as $dimensi)
                                <tr>
                                    <td class="padat">{{ $loop->iteration }}</td>
                                    <td>{{ $dimensi['label'] }}</td>
                                    <td class="padat"><strong>{{ $dimensi['skor'] }}</strong></td>
                                    <td class="padat">{{ $dimensi['maks'] }}</td>
                                    <td>
                                        <div class="progress progress-sm" style="margin-bottom: 2px">
                                            <div class="progress-bar progress-bar-primary" style="width: {{ $dimensi['persen'] }}%"></div>
                                        </div>
                                        {{ number_format($dimensi['persen'], 2, ',', '.') }}%
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="text-muted">
                    Sumber: Kementerian Desa dan Pembangunan Daerah Tertinggal (Indeks Desa, Permendesa PDTT No. 9 Tahun 2024).
                    Skor maksimum dimensi mengikuti lampiran peraturan tersebut.
                </p>
            @endif
        </div>
    </div>
@endsection
