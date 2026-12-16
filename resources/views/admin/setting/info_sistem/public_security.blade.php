{{-- Status penjaga public/.htaccess (premium#7534) --}}
<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title">Keutuhan Berkas public/</h3>
    </div>
    <div class="box-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr><th>Berkas</th><th>Isi</th><th>Readonly</th><th>Pemilik berbeda dari user PHP</th></tr>
            </thead>
            <tbody>
                @foreach ($public_guard['files'] as $nama => $b)
                    <tr>
                        <td><code>public/{{ $nama }}</code></td>
                        <td>
                            @if ($b['intact'])
                                <span class="label label-success">Utuh</span>
                            @else
                                <span class="label label-danger">Berbeda dari bawaan</span>
                            @endif
                        </td>
                        <td>{{ $b['readonly'] ? 'Ya' : 'Tidak' }}</td>
                        <td>
                            @if ($b['owner_differs'] === null)
                                <span class="text-muted">tidak diketahui</span>
                            @else
                                {{ $b['owner_differs'] ? 'Ya (lebih aman)' : 'Tidak (tema masih bisa mengubah izin)' }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if (! ($public_guard['enabled'] ?? true))
            <div class="alert alert-warning">Penjaga dimatikan (<code>$config['penjaga_public'] = false;</code> di <code>desa/config/config.php</code>). <code>public/.htaccess</code> dan <code>public/index.php</code> <strong>tidak</strong> dipulihkan otomatis; pastikan Anda memeriksanya sendiri.
                @if (can('u'))
                    <br><a href="#" onclick="submitPostRequest('{{ route('info_sistem.pulihkan_public') }}', 'POST'); return false;" class="btn btn-flat btn-sm btn-warning" style="margin-top: 10px;"><i class="fa fa-undo"></i> Pulihkan ke Bawaan Rilis</a>
                @endif
            </div>
        @endif
        @foreach ($public_guard['files'] as $nama => $b)
            @if (! ($b['stub_available'] ?? true))
                <div class="alert alert-danger">Berkas bawaan <code>resources/stubs</code> untuk <code>public/{{ $nama }}</code> hilang atau kosong (pembaruan tidak lengkap?). Pemulihan dihentikan agar berkas tidak ditimpa kosong; unggah ulang paket pembaruan secara utuh.</div>
            @endif
        @endforeach
        @if (! empty($public_guard['rewrite_base']))
            <p>RewriteBase aktif: <code>{{ $public_guard['rewrite_base'] }}</code></p>
        @endif
        @if (! $public_guard['writable'])
            <div class="alert alert-warning">Folder <code>public/</code> tidak dapat ditulis oleh PHP, sehingga pemulihan otomatis tidak bisa berjalan. Periksa izin folder.</div>
        @endif
    </div>
</div>

<div class="box box-warning">
    <div class="box-header with-border">
        <h3 class="box-title">Kejadian Penimpaan Terakhir</h3>
    </div>
    <div class="box-body">
        @if (count($public_guard['events']) === 0)
            <p class="text-muted">Belum ada berkas yang perlu dipulihkan.</p>
        @else
            <div class="alert alert-warning">
                Berkas <code>public/</code> pernah ditimpa. Periksa isi <code>public/</code> untuk berkas yang tidak dikenal, karena berkas bridge bisa saja sudah tertinggal.
            </div>
            <table class="table table-bordered table-striped">
                <thead><tr><th>Waktu</th><th>Berkas</th><th>Pemicu</th><th>Tema aktif</th><th>Hasil</th></tr></thead>
                <tbody>
                    @foreach ($public_guard['events'] as $k)
                        <tr>
                            <td>{{ $k['last_time'] ?? ($k['time'] ?? '-') }}@if (($k['count'] ?? 1) > 1) <span class="text-muted">({{ $k['count'] }}x sejak {{ $k['time'] ?? '-' }})</span>@endif</td>
                            <td><code>public/{{ $k['file'] ?? '-' }}</code></td>
                            <td>{{ $k['trigger'] ?? '-' }}</td>
                            <td>{{ $k['theme'] ?? '-' }}</td>
                            <td>{{ ($k['failed'] ?? false) ? 'Gagal: ' . ($k['message'] ?? '') : 'Dipulihkan' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

{{-- Keutuhan isi modul terpasang terhadap manifes hash --}}
@isset($module_guard)
<div class="box box-primary" id="module_guard">
    <div class="box-header with-border">
        <h3 class="box-title">Keutuhan Isi Modul</h3>
    </div>
    <div class="box-body">
        @if (! ($module_guard['enabled'] ?? true))
            <div class="alert alert-warning">Penjaga modul dimatikan (<code>$config['penjaga_modul'] = false;</code> di <code>desa/config/config.php</code>). Isi modul <strong>tidak</strong> dibandingkan dengan manifes hash.</div>
        @elseif ($module_guard['external'] ?? false)
            <div class="alert alert-info">Folder <code>Modules/</code> dikelola eksternal (dibagi lintas desa), sehingga manifes hash lokal tidak dipakai.</div>
        @endif
        @if (count($module_guard['modules']) === 0)
            <p class="text-muted">Belum ada modul terpasang.</p>
        @else
            <table class="table table-bordered table-striped">
                <thead>
                    <tr><th>Modul</th><th>Versi</th><th>Status</th><th>Berubah</th><th>Bertambah</th><th>Hilang</th><th>Manifes dicatat</th></tr>
                </thead>
                <tbody>
                    @foreach ($module_guard['modules'] as $nama => $m)
                        <tr>
                            <td><code>{{ $nama }}</code></td>
                            <td>{{ $m['version'] ?? '-' }}</td>
                            <td>
                                @if ($m['status'] === 'intact')
                                    <span class="label label-success">Utuh</span>
                                @elseif ($m['status'] === 'modified')
                                    <span class="label {{ $m['counts']['severe'] > 0 ? 'label-danger' : 'label-warning' }}">Ada perubahan</span>
                                @elseif ($m['status'] === 'external')
                                    <span class="label label-info">Dikelola eksternal</span>
                                @elseif ($m['status'] === 'no_manifest')
                                    <span class="label label-default">Belum ada manifes</span>
                                @else
                                    <span class="label label-default">Belum diperiksa</span>
                                @endif
                            </td>
                            <td>{{ $m['counts']['changed'] }}</td>
                            <td>{{ $m['counts']['added'] }}</td>
                            <td>{{ $m['counts']['missing'] }}</td>
                            <td>{{ $m['recorded_at'] ?? '-' }}@if (! empty($m['source'])) <span class="text-muted">({{ $m['source'] }}, {{ $m['file_count'] }} berkas)</span>@endif</td>
                        </tr>
                        @if ($m['status'] === 'modified')
                            <tr>
                                <td colspan="7">
                                    <div class="alert {{ $m['counts']['severe'] > 0 ? 'alert-danger' : 'alert-warning' }}" style="margin-bottom: 0;">
                                        @if ($m['counts']['severe'] > 0)
                                            <strong>{{ $m['counts']['severe'] }} berkas kode/server pada modul {{ $nama }} berbeda dari manifes.</strong> Bila Anda tidak mengubahnya sendiri, anggap modul ini tidak tepercaya dan pasang ulang dari sumber resmi.
                                        @else
                                            Berkas pada modul {{ $nama }} berbeda dari manifes.
                                        @endif
                                        Bila perubahan disengaja, jalankan <code>php artisan opensid:periksa-modul {{ $nama }} --terima</code>.
                                        <ul style="margin: 8px 0 0;">
                                            @foreach ($m['items'] as $item)
                                                <li><code>{{ $nama }}/{{ $item['file'] }}</code> ({{ ['changed' => 'berubah', 'added' => 'bertambah', 'missing' => 'hilang'][$item['type']] ?? $item['type'] }}@if ($item['severe']), berat @endif)</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
            <p class="text-muted">Pemeriksaan terakhir: {{ $module_guard['last_run'] ?? 'belum pernah' }}. Penjaga hanya menandai; modul tidak diubah atau dinonaktifkan otomatis.</p>
        @endif
    </div>
</div>
@endisset
