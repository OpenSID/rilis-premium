{{--
    Komponen tampilan publik Indeks Desa (dipakai tampilan bawaan dan semua tema bawaan).
    Mandiri: CSS dibatasi pada .ids (tanpa bergantung pada kerangka CSS tema), tanpa pustaka grafik
    (pie dan batang digambar dengan SVG). Data dari API internal route('api.indeks_desa', $tahun);
    seluruh isi dinamis disisipkan dengan textContent.

    Dipakai di dalam layout tema:  @include('web.indeks_desa.konten', ['tahun' => $tahun])
    Variabel: $tahun
--}}
@php
    $sebutDesa      = ucfirst((string) (setting('sebutan_desa') ?: 'Desa'));
    $sebutKecamatan = ucfirst((string) (setting('sebutan_kecamatan') ?: 'Kecamatan'));
    $sebutKabupaten = ucfirst((string) (setting('sebutan_kabupaten') ?: 'Kabupaten'));
    $namaProvinsi   = (string) (identitas('nama_propinsi') ?? '-');
@endphp

<style>
    .ids {
        --ids-aksen: #157a60; --ids-aksen-muda: #e3f3ee;
        --ids-bg: #ffffff; --ids-bg2: #f8fafc; --ids-garis: #dbe5ef;
        --ids-teks: #0f172a; --ids-teks2: #64748b;
        --ids-baik: #15803d; --ids-baik-bg: #ecfdf3; --ids-baik-garis: #b7e4c7;
        --ids-warn: #b45309; --ids-warn-bg: #fff7ea; --ids-warn-garis: #f6d9a8;
        color: var(--ids-teks); font-size: 14px; line-height: 1.45;
    }
    .dark .ids, [data-theme="dark"] .ids {
        --ids-aksen-muda: #12352c; --ids-bg: #111c2b; --ids-bg2: #16233a; --ids-garis: #2a3b55;
        --ids-teks: #e5edf7; --ids-teks2: #9fb0c6;
        --ids-baik: #6ee7a0; --ids-baik-bg: #123524; --ids-baik-garis: #1f5a3c;
        --ids-warn: #fbbf6b; --ids-warn-bg: #3a2a10; --ids-warn-garis: #6b4a16;
    }
    .ids *, .ids *::before, .ids *::after { box-sizing: border-box; }
    .ids [hidden] { display: none !important; }
    .ids-memuat { color: var(--ids-teks2); padding: 16px 0; }
    .ids-galat { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 14px; border-radius: 10px; margin: 12px 0; }

    .ids-ringkas { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin: 12px 0 16px; }
    .ids-kartu, .ids-stat { background: var(--ids-bg); border: 1px solid var(--ids-garis); border-radius: 14px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); }
    .ids-stat { display: flex; gap: 14px; align-items: center; padding: 18px; overflow: hidden; position: relative; min-width: 0; }
    .ids-stat::after { content: ""; position: absolute; right: -26px; bottom: -34px; width: 96px; height: 96px; border-radius: 50%; background: var(--ids-aksen-muda); opacity: .7; }
    .ids-ikon { flex: none; width: 52px; height: 52px; border-radius: 12px; display: grid; place-items: center; background: var(--ids-aksen); color: #fff; position: relative; z-index: 1; }
    .ids-ikon svg { width: 26px; height: 26px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .ids-stat-isi { position: relative; z-index: 1; min-width: 0; }
    .ids-label { font-size: 12px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: var(--ids-teks2); }
    .ids-nilai { font-size: 28px; font-weight: 800; line-height: 1.15; }
    .ids-sub { color: var(--ids-teks2); font-size: 13px; }
    .ids-ubah { display: inline-block; margin-top: 2px; padding: 1px 8px; border-radius: 999px; font-size: 12px; font-weight: 700; background: var(--ids-aksen-muda); color: var(--ids-aksen); }
    .ids-ubah.turun { background: #fee2e2; color: #b91c1c; }

    .ids-dua { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; align-items: stretch; }
    .ids-kepala { padding: 18px 20px 14px; border-bottom: 1px solid var(--ids-garis); background: var(--ids-bg2); border-radius: 14px 14px 0 0; display: flex; gap: 12px; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; }
    .ids-kepala h2 { margin: 0; font-size: 19px; font-weight: 800; line-height: 1.25; color: var(--ids-teks); }
    .ids-kepala p { margin: 2px 0 0; color: var(--ids-teks2); font-size: 13px; }
    .ids-badan { padding: 16px; }

    .ids-identitas { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .ids-item { background: var(--ids-bg2); border: 1px solid var(--ids-garis); border-radius: 10px; padding: 10px 14px; min-width: 0; }
    .ids-item span { display: block; font-size: 12px; color: var(--ids-teks2); font-weight: 600; }
    .ids-item strong { display: block; font-size: 15px; word-break: break-word; }
    .ids-sorot { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 12px; }
    .ids-sorot div { display: flex; gap: 10px; align-items: center; padding: 12px 14px; border-radius: 10px; border: 1px solid; min-width: 0; }
    .ids-sorot svg { flex: none; width: 24px; height: 24px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .ids-sorot small { display: block; font-size: 12px; font-weight: 600; }
    .ids-sorot strong { display: block; font-size: 15px; }
    .ids-sorot .baik { background: var(--ids-baik-bg); border-color: var(--ids-baik-garis); color: var(--ids-baik); }
    .ids-sorot .perhatian { background: var(--ids-warn-bg); border-color: var(--ids-warn-garis); color: var(--ids-warn); }

    .ids-pilih { display: inline-flex; border: 1px solid var(--ids-garis); border-radius: 8px; overflow: hidden; background: var(--ids-bg); }
    .ids-pilih button { border: 0; background: transparent; padding: 8px 18px; font: inherit; font-weight: 700; cursor: pointer; color: var(--ids-teks); }
    .ids-pilih button[aria-pressed="true"] { background: var(--ids-aksen); color: #fff; }
    .ids-grafik { display: flex; gap: 18px; align-items: center; justify-content: center; flex-wrap: wrap; min-height: 290px; }
    .ids-pie { width: 100%; max-width: 280px; height: auto; }
    .ids-pie path { stroke: var(--ids-bg); stroke-width: 2; cursor: default; transition: opacity .15s; }
    .ids-pie text { fill: var(--ids-teks); }
    .ids-legenda { list-style: none; margin: 0; padding: 0; display: grid; gap: 6px; min-width: 190px; }
    .ids-legenda li { display: flex; gap: 8px; align-items: center; font-size: 13px; }
    .ids-legenda i { width: 12px; height: 12px; border-radius: 3px; flex: none; }
    .ids-legenda b { margin-left: auto; padding-left: 10px; }
    .ids-batang { width: 100%; display: grid; gap: 14px; }
    .ids-batang-baris .ids-baris-atas { display: flex; justify-content: space-between; gap: 8px; font-size: 13px; margin-bottom: 4px; }

    .ids-bar { height: 10px; border-radius: 999px; background: var(--ids-garis); overflow: hidden; }
    .ids-bar > div { height: 100%; border-radius: 999px; }

    .ids-tabel-bungkus { overflow-x: auto; padding: 16px; }
    .ids-tabel { width: 100%; border-collapse: collapse; border: 1px solid var(--ids-garis); font-size: 14px; }
    .ids-tabel th, .ids-tabel td { padding: 12px 14px; border-bottom: 1px solid var(--ids-garis); text-align: left; }
    .ids-tabel th { text-align: center; font-size: 12px; letter-spacing: .03em; text-transform: uppercase; background: var(--ids-bg); }
    .ids-tabel tbody tr:nth-child(odd) { background: var(--ids-bg2); }
    .ids-tabel td.tengah { text-align: center; }
    .ids-sumber { color: var(--ids-teks2); font-size: 13px; padding: 0 20px 18px; margin: 0; }
    .ids-seksi { margin-bottom: 16px; }

    @media (max-width: 1000px) { .ids-ringkas { grid-template-columns: repeat(2, 1fr); } .ids-dua { grid-template-columns: 1fr; } }
    @media (max-width: 600px) { .ids-ringkas, .ids-identitas, .ids-sorot { grid-template-columns: 1fr; } }
</style>

<div class="ids" id="ids-root">
    <p class="ids-memuat" id="ids-memuat">Memuat data Indeks Desa...</p>
    <div class="ids-galat" id="ids-galat" role="alert" hidden></div>

    <div id="ids-isi" hidden>
        <div class="ids-ringkas">
            <div class="ids-stat">
                <div class="ids-ikon"><svg viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/></svg></div>
                <div class="ids-stat-isi">
                    <div class="ids-label">Nilai Indeks Desa</div>
                    <div class="ids-nilai" id="ids-nilai"></div>
                    <div class="ids-sub">Skala 0–100 <span class="ids-ubah" id="ids-ubah" hidden></span></div>
                </div>
            </div>
            <div class="ids-stat">
                <div class="ids-ikon"><svg viewBox="0 0 24 24"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 19h.01M12 19h.01M16 19h.01"/></svg></div>
                <div class="ids-stat-isi">
                    <div class="ids-label">Total Skor Dimensi</div>
                    <div class="ids-nilai" id="ids-total"></div>
                    <div class="ids-sub" id="ids-total-sub"></div>
                </div>
            </div>
            <div class="ids-stat">
                <div class="ids-ikon"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></div>
                <div class="ids-stat-isi">
                    <div class="ids-label">Dimensi Terdata</div>
                    <div class="ids-nilai" id="ids-jml"></div>
                    <div class="ids-sub" id="ids-jml-sub"></div>
                </div>
            </div>
            <div class="ids-stat">
                <div class="ids-ikon" id="ids-status-ikon"><svg viewBox="0 0 24 24"><path d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5z"/><path d="m9 12 2 2 4-4"/></svg></div>
                <div class="ids-stat-isi">
                    <div class="ids-label">Status {{ $sebutDesa }}</div>
                    <div class="ids-nilai" id="ids-status"></div>
                    <div class="ids-sub" id="ids-status-sub"></div>
                </div>
            </div>
        </div>

        <div class="ids-dua">
            <section class="ids-kartu">
                <div class="ids-kepala">
                    <div>
                        <h2>Identitas Wilayah</h2>
                        <p>Data wilayah dan identitas {{ strtolower($sebutDesa) }}.</p>
                    </div>
                </div>
                <div class="ids-badan">
                    <div class="ids-identitas">
                        <div class="ids-item"><span>Tahun Data</span><strong id="ids-tahun"></strong></div>
                        <div class="ids-item"><span>Kode {{ $sebutDesa }}</span><strong id="ids-kode"></strong></div>
                        <div class="ids-item"><span>{{ $sebutDesa }}</span><strong id="ids-desa"></strong></div>
                        <div class="ids-item"><span>{{ $sebutKecamatan }}</span><strong id="ids-kec"></strong></div>
                        <div class="ids-item"><span>{{ $sebutKabupaten }}</span><strong id="ids-kab"></strong></div>
                        <div class="ids-item"><span>Provinsi</span><strong>{{ $namaProvinsi }}</strong></div>
                    </div>
                    <div class="ids-sorot">
                        <div class="baik">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12 4-4 4 4M12 8v8"/></svg>
                            <span><small>Capaian tertinggi</small><strong id="ids-tertinggi"></strong></span>
                        </div>
                        <div class="perhatian">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
                            <span><small>Perlu perhatian</small><strong id="ids-terendah"></strong></span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="ids-kartu">
                <div class="ids-kepala">
                    <div>
                        <h2>Enam Dimensi Indeks Desa</h2>
                        <p>Pie: komposisi skor. Batang: capaian terhadap skor maksimum tiap dimensi.</p>
                    </div>
                    <div class="ids-pilih" role="group" aria-label="Jenis grafik">
                        <button type="button" id="ids-btn-pie" aria-pressed="true">Pie</button>
                        <button type="button" id="ids-btn-batang" aria-pressed="false">Batang</button>
                    </div>
                </div>
                <div class="ids-badan"><div class="ids-grafik" id="ids-grafik"></div></div>
            </section>
        </div>

        <section class="ids-kartu ids-seksi">
            <div class="ids-kepala">
                <div>
                    <h2>Rincian Skor per Dimensi</h2>
                    <p>Nilai dan status sesuai penetapan resmi untuk tahun terpilih.</p>
                </div>
            </div>
            <div class="ids-tabel-bungkus">
                <table class="ids-tabel">
                    <thead>
                        <tr><th>No.</th><th>Dimensi</th><th>Skor</th><th>Maksimum</th><th>Capaian</th></tr>
                    </thead>
                    <tbody id="ids-dimensi"></tbody>
                </table>
            </div>
            <p class="ids-sumber" id="ids-sumber"></p>
        </section>
    </div>
</div>

<script>
    (function () {
        var WARNA = ['#0f766e', '#0e7490', '#2563eb', '#7c3aed', '#be185d', '#b45309'];
        var WARNA_STATUS = { 'MANDIRI': '#15803d', 'MAJU': '#2563eb', 'BERKEMBANG': '#d97706', 'TERTINGGAL': '#ea580c', 'SANGAT TERTINGGAL': '#dc2626' };
        var NS = 'http://www.w3.org/2000/svg';
        var data = null, jenis = 'pie';

        var el = function (id) { return document.getElementById(id); };
        var teks = function (id, nilai) { var e = el(id); if (e) { e.textContent = nilai; } };
        var desimal = function (n, d) { return Number(n).toLocaleString('id-ID', { minimumFractionDigits: d === undefined ? 2 : d, maximumFractionDigits: d === undefined ? 2 : d }); };
        var buat = function (tag, atribut, isi) {
            var e = document.createElement(tag);
            Object.keys(atribut || {}).forEach(function (k) { e.setAttribute(k, atribut[k]); });
            if (isi !== undefined) { e.textContent = isi; }
            return e;
        };
        var svg = function (tag, atribut) {
            var e = document.createElementNS(NS, tag);
            Object.keys(atribut || {}).forEach(function (k) { e.setAttribute(k, atribut[k]); });
            return e;
        };
        var galat = function (pesan) {
            el('ids-memuat').hidden = true;
            teks('ids-galat', pesan);
            el('ids-galat').hidden = false;
        };

        function gambarPie(d) {
            var total = d.dimensi.reduce(function (a, x) { return a + x.skor; }, 0) || 1;
            var wadah = el('ids-grafik'); wadah.textContent = '';
            var s = svg('svg', { viewBox: '-110 -110 220 220', 'class': 'ids-pie', role: 'img', 'aria-label': 'Komposisi skor enam dimensi' });
            var sudut = -Math.PI / 2, R = 100, r = 56;
            d.dimensi.forEach(function (x, i) {
                var sapuan = (x.skor / total) * Math.PI * 2, akhir = sudut + sapuan, besar = sapuan > Math.PI ? 1 : 0;
                var p = function (rad, a) { return (rad * Math.cos(a)).toFixed(2) + ' ' + (rad * Math.sin(a)).toFixed(2); };
                var path = svg('path', { d: 'M ' + p(R, sudut) + ' A ' + R + ' ' + R + ' 0 ' + besar + ' 1 ' + p(R, akhir) + ' L ' + p(r, akhir) + ' A ' + r + ' ' + r + ' 0 ' + besar + ' 0 ' + p(r, sudut) + ' Z', fill: WARNA[i % WARNA.length] });
                var tt = svg('title'); tt.textContent = x.label + ': ' + desimal(x.skor / total * 100, 1) + '% (skor ' + x.skor + ')';
                path.appendChild(tt); s.appendChild(path); sudut = akhir;
            });
            var t1 = svg('text', { x: 0, y: -2, 'text-anchor': 'middle', 'font-size': 22, 'font-weight': 800 }); t1.textContent = total;
            var t2 = svg('text', { x: 0, y: 16, 'text-anchor': 'middle', 'font-size': 11 }); t2.textContent = 'dari ' + d.maks_total;
            s.appendChild(t1); s.appendChild(t2); wadah.appendChild(s);

            var ul = buat('ul', { 'class': 'ids-legenda' });
            d.dimensi.forEach(function (x, i) {
                var li = buat('li'); var kotak = buat('i'); kotak.style.background = WARNA[i % WARNA.length];
                li.appendChild(kotak); li.appendChild(buat('span', {}, x.label)); li.appendChild(buat('b', {}, desimal(x.skor / total * 100, 1) + '%'));
                ul.appendChild(li);
            });
            wadah.appendChild(ul);
        }

        function gambarBatang(d) {
            var wadah = el('ids-grafik'); wadah.textContent = '';
            var kotak = buat('div', { 'class': 'ids-batang' });
            d.dimensi.forEach(function (x, i) {
                var baris = buat('div', { 'class': 'ids-batang-baris' });
                var atas = buat('div', { 'class': 'ids-baris-atas' });
                atas.appendChild(buat('span', {}, x.label)); atas.appendChild(buat('b', {}, desimal(x.persen) + '%'));
                var bar = buat('div', { 'class': 'ids-bar', title: x.skor + ' dari ' + x.maks }); var isi = buat('div');
                isi.style.width = Math.min(100, Number(x.persen)) + '%'; isi.style.background = WARNA[i % WARNA.length];
                bar.appendChild(isi); baris.appendChild(atas); baris.appendChild(bar); kotak.appendChild(baris);
            });
            wadah.appendChild(kotak);
        }

        function pilihGrafik(j) {
            jenis = j;
            el('ids-btn-pie').setAttribute('aria-pressed', j === 'pie' ? 'true' : 'false');
            el('ids-btn-batang').setAttribute('aria-pressed', j === 'batang' ? 'true' : 'false');
            if (data) { (j === 'pie' ? gambarPie : gambarBatang)(data); }
        }

        function tampilkan(d) {
            data = d;
            var warna = WARNA_STATUS[String(d.status).toUpperCase()] || '#157a60';
            teks('ids-nilai', desimal(d.nilai));
            teks('ids-total', d.skor_total);
            teks('ids-total-sub', 'Dari ' + d.maks_total + ' poin');
            teks('ids-jml', d.dimensi.length);
            teks('ids-jml-sub', 'Dari ' + d.dimensi.length + ' dimensi penilaian');
            teks('ids-status', String(d.status).charAt(0).toUpperCase() + String(d.status).slice(1).toLowerCase());
            teks('ids-status-sub', 'Penetapan resmi ' + d.tahun);
            el('ids-status').style.color = warna; el('ids-status-ikon').style.background = warna;
            teks('ids-tahun', d.tahun); teks('ids-kode', d.kode_desa || '-');
            teks('ids-desa', d.nama_desa || '-'); teks('ids-kec', d.nama_kec || '-'); teks('ids-kab', d.nama_kab || '-');

            if (d.pembanding) {
                var u = el('ids-ubah'), naik = d.pembanding.selisih >= 0;
                u.textContent = (naik ? '▲ +' : '▼ ') + desimal(d.pembanding.selisih) + ' dari ' + d.pembanding.tahun;
                u.className = 'ids-ubah' + (naik ? '' : ' turun'); u.hidden = false;
            }

            var urut = d.dimensi.slice().sort(function (a, b) { return b.persen - a.persen; });
            teks('ids-tertinggi', urut[0].label + ' (' + desimal(urut[0].persen) + '%)');
            teks('ids-terendah', urut[urut.length - 1].label + ' (' + desimal(urut[urut.length - 1].persen) + '%)');

            var tbody = el('ids-dimensi'); tbody.textContent = '';
            d.dimensi.forEach(function (x, i) {
                var tr = buat('tr');
                tr.appendChild(buat('td', { 'class': 'tengah' }, (i < 9 ? '0' : '') + (i + 1)));
                tr.appendChild(buat('td', {}, x.label));
                var td = buat('td', { 'class': 'tengah' }); td.appendChild(buat('strong', {}, x.skor)); tr.appendChild(td);
                tr.appendChild(buat('td', { 'class': 'tengah' }, x.maks));
                tr.appendChild(buat('td', { 'class': 'tengah' }, desimal(x.persen) + '%'));
                tbody.appendChild(tr);
            });

            teks('ids-sumber', 'Sumber: Kementerian Desa dan Pembangunan Daerah Tertinggal · Indeks Desa (Permendesa PDTT No. 9 Tahun 2024)' + (d.sumber ? ' · ' + d.sumber : '') + '.');
            pilihGrafik(jenis);
            el('ids-memuat').hidden = true;
            el('ids-isi').hidden = false;
        }

        var jalankan = function () {
            el('ids-btn-pie').addEventListener('click', function () { pilihGrafik('pie'); });
            el('ids-btn-batang').addEventListener('click', function () { pilihGrafik('batang'); });

            fetch(@json(route('api.indeks_desa', $tahun)), { headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, json: j }; }); })
                .then(function (hasil) {
                    if (!hasil.ok || !hasil.json.data) { return galat(hasil.json.message || 'Data Indeks Desa tidak tersedia.'); }
                    tampilkan(hasil.json.data);
                })
                .catch(function () { galat('Tidak dapat memuat data Indeks Desa.'); });
        };

        if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', jalankan); } else { jalankan(); }
    })();
</script>
