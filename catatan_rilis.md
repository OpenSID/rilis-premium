Rilis versi 2612.0.2 ini berisi perbaikan restore database menghilangkan view sehingga halaman yang memakainya galat dan perbaikan lainnya yang diminta oleh komunitas SID.



### BUG


1. [7923](https://github.com/OpenSID/premium/issues/7923) Perbaikan login admin dan form CI3 ditolak CSRF (403) bila provider memakai facade View saat boot, karena extendViewInstance() mengganti view factory.
2. [7714](https://github.com/OpenSID/premium/issues/7714) Perbaikan halaman instalasi awal HTTP 500 "Database connection [] not configured" saat database belum dikonfigurasi.
3. [12268](https://github.com/OpenSID/OpenSID/issues/12268) Perbaikan migrasi 2026050171 gagal memasang foreign key artikel ke kategori karena tipe kolom tidak cocok.
4. [12267](https://github.com/OpenSID/OpenSID/issues/12267) Perbaikan restore database menghilangkan view sehingga halaman yang memakainya galat.
5. [12265](https://github.com/OpenSID/OpenSID/issues/12265) Perbaikan backup database gagal dibuat di SiapPakai (PKS).
6. [12333](https://github.com/OpenSID/OpenSID/issues/12333) Perbaikan pengguna di grup nonaktif tetap bisa login.
7. [8005](https://github.com/OpenSID/premium/issues/8005) Perbaikan bersihkan data peserta tidak valid menampilkan peserta desa lain.
8. [8006](https://github.com/OpenSID/premium/issues/8006) Perbaikan program bantuan OpenKab (config_id kosong) masih dapat dihapus dan diubah dari desa.
9. [8030](https://github.com/OpenSID/premium/issues/8030) Perbaikan  impor penduduk gagal bila kolom lat/lng terisi karena config_id tabel tweb_penduduk_map tidak terisi.
10. [12254](https://github.com/OpenSID/OpenSID/issues/12254) Perbaikan verifikasi email selalu gagal — site_url() tidak terdefinisi di template email.
11. [12255](https://github.com/OpenSID/OpenSID/issues/12255) Perbaikan beranda admin 500 saat info rilis terbaru gagal diambil.
12. [7974](https://github.com/OpenSID/premium/issues/7974) Perbaikan beranda admin 500 di hosting dengan open_basedir: ShortcutModule memeriksa file di folder Modules/ sebagai direktori.
13. [8001](https://github.com/OpenSID/premium/issues/8001) Perbaikan beranda galat 500 "Tema mengambil data langsung dari database" karena kategori artikel headline tidak dimuat.
14. [12261](https://github.com/OpenSID/OpenSID/issues/12261) Perbaikan halaman peta berhenti dengan error "coordinates must contain numbers" bila ada data koordinat yang tidak valid.
15. [#12258](https://github.com/OpenSID/OpenSID/issues/12258) Perbaikan unduh tema dari bursa gagal karena helper CI3 delete_files() tidak tersedia di Laravel.
16. [8114](https://github.com/OpenSID/premium/issues/8114) Perbaikan berbagai galat dan validasi pada modul admin hasil audit Laravel-native.
17. [7484](https://github.com/OpenSID/premium/issues/7484) Perbaikan tambah Rumah Tangga Kolektif tidak menghubungkan kepala keluarga ke rumah tangga yang dibuat.
18. [7995](https://github.com/OpenSID/premium/issues/7995) Perbaikan nomor rumah tangga dari Tambah Rumah Tangga Kolektif dihitung dengan Rtm::max('no_kk') sehingga bisa bentrok atau tidak sesuai format.
19. [7994](https://github.com/OpenSID/premium/issues/7994) Perbaikan kepala keluarga hasil Tambah Rumah Tangga Kolektif sebelumnya tetap tidak terhubung ke rumah tangganya.
20. [12318](https://github.com/OpenSID/OpenSID/issues/12318) Perbaikan isian sumber biaya dan realisasi anggaran pembangunan terpotong di 12 digit serta form tidak dapat disimpan saat SILPA melebihi 12 digit.
21. [12247](https://github.com/OpenSID/OpenSID/issues/12247) Perbaikan total statistik kepemilikan KIA melebihi jumlah penduduk usia 0–16 tahun.
22. [12304](https://github.com/OpenSID/OpenSID/issues/12304) Perbaikan grafik APBDes menampilkan pendapatan dan pembiayaan Rp0 untuk tahun hasil impor Siskeudes lama.
23. [12275](https://github.com/OpenSID/OpenSID/issues/12275) Perbaikan Buku Induk Penduduk menampilkan JANDA/DUDA untuk status perkawinan yang belum diisi.
24. [8004](https://github.com/OpenSID/premium/issues/8004) Perbaikan ubah program bantuan sasaran Keluarga yang sudah berpeserta mengosongkan pilihan Penerima.
25. [8010](https://github.com/OpenSID/premium/issues/8010) Perbaikan keterangan program bantuan ter-encode berulang setiap kali disimpan.
26. [8011](https://github.com/OpenSID/premium/issues/8011) Perbaikan ringkasan impor program bantuan tidak tampil dan impor tanpa ganti data membuat program duplikat.
27. [8108](https://github.com/OpenSID/premium/issues/8108) Perbaikan TTE surat gagal bila PDF surat belum pernah dibuka, karena PDF hanya dibuat saat pratinjau atau unduh.
28. [7486](https://github.com/OpenSID/premium/issues/7486) Perbaikan aksi Kembalikan surat di Arsip Layanan tetap menampilkan "Berhasil dikembalikan" padahal prosesnya gagal.
29. [12325](https://github.com/OpenSID/OpenSID/issues/12325) Perbaikan form Surat Keluar dan Surat Masuk menghapus semua isian saat validasi server gagal.
30. [#12250](https://github.com/OpenSID/OpenSID/issues/12250) Perbaikan cetak arsip dokumen melalui sub menu arsip desa di menu buku administrasi desa eror 404.
31. [8002](https://github.com/OpenSID/premium/issues/8002) Perbaikan /first/artikel yang galat 500 dengan redirect permanen ke beranda.
32. [12342](https://github.com/OpenSID/OpenSID/issues/12342) Perbaikan menu Informasi Publik error 500 saat folder modul PPID ada.
33. [8116](https://github.com/OpenSID/premium/issues/8116) Perbaikan cache aset tema tidak diperbarui karena ?v= memakai versi OpenSID.
34. [7485](https://github.com/OpenSID/premium/issues/7485) Perbaikan notifikasi permohonan surat dikirim memakai id permohonan sebagai id penduduk.
35. [8050](https://github.com/OpenSID/premium/issues/8050) Perbaikan impor program bantuan dengan nama program yang sudah ada menampilkan pesan galat database mentah.
36. [12282](https://github.com/OpenSID/OpenSID/issues/12282) Perbaikan filter kosong pada API membuat tabel tema tampil 0 entri.
37. [12322](https://github.com/OpenSID/OpenSID/issues/12322) Perbaikan tampilan Tinjau PDF di Pengaturan Surat Dinas berbeda dengan editor dan hasil cetak.
38. [12329](https://github.com/OpenSID/OpenSID/issues/12329) Perbaikan status perkawinan kosong pada cetak/unduh Buku KTP dan KK.
39. [12273](https://github.com/OpenSID/OpenSID/issues/12273) Perbaikan nomor KK tercetak dua kali dan data bergeser pada cetak Laporan Analisis.
40. [12301](https://github.com/OpenSID/OpenSID/issues/12301) Perbaikan tombol Unduh dokumen tidak berfungsi di halaman Informasi Publik dan Peraturan Desa pada tema Palanta, Seruit Lite, Lestari dan Wira.



### KEAMANAN

1. [6919](https://github.com/OpenSID/premium/issues/6919) Menutup celah IDOR hapus anggota Rumah Tangga dengan validasi kepemilikan RTM.
2. [7482](https://github.com/OpenSID/premium/issues/7482) Perbaikan pengecekan izin isCan yang hilang pada aksi ubah (Wilayah, Keluarga, Surat, Surat Dinas).
3. [8041](https://github.com/OpenSID/premium/issues/8041) Perbaikan izin aksi tulis pada route Laravel hanya dijaga hak baca.
4. [8042](https://github.com/OpenSID/premium/issues/8042) Menutup celah SQL injection pada filter Buku Induk dan modul Analisis, login e-KTP Kehadiran tanpa kredensial, serta akses dokumen penduduk dan kolom artikel.
5. [8191](https://github.com/OpenSID/premium/issues/8191) Perbaikan celah prioritas tinggi di area sistem dan GIS modul Laravel-native.
6. [8190](https://github.com/OpenSID/premium/issues/8190) Perbaikan celah prioritas sedang di area sistem, GIS, aset, dan pembangunan modul Laravel-native.
7. [7569](https://github.com/OpenSID/premium/issues/7569) Perbaikan celah XSS pada form pengaturan surat dinas.
8. [7569](https://github.com/OpenSID/premium/issues/7569) Paket modul dipasang tanpa penyaringan jenis berkas dan verifikasi integritas, folder Modules tidak dijaga setelah terpasang.
10. [8194](https://github.com/OpenSID/premium/issues/8194) Perubahan isi modul setelah terpasang tidak terdeteksi, tambah manifes hash SHA-256 per modul dan penjaga di Info Sistem.
11. [8197](https://github.com/OpenSID/premium/issues/8197) Perbaikan parameter query pada halaman publik dan API modul yang lolos tanpa pemeriksaan.
12. [8210](https://github.com/OpenSID/premium/issues/8210) Perbaikan ketidaksesuaian hak akses grup pada controller dan route admin.



### TEKNIS


1. [#7979](https://github.com/OpenSID/premium/issues/7979) Beralih dari PHP-CS-Fixer ke Laravel Pint untuk standar gaya kode.
2. [#12260](https://github.com/OpenSID/OpenSID/issues/12260) Pemeriksaan helper CI3 belum menjangkau kode Laravel-native modul dan view, serta materi agen belum memuat pelajaran bug pasca refaktor.
3. [8033](https://github.com/OpenSID/premium/issues/8033) Perbaikan beranda admin menjalankan query setting_aplikasi dan pencarian super admin berulang kali dalam satu request (N+1).
4. [8054](https://github.com/OpenSID/premium/issues/8054) Perbaikan performa Laporan Bulanan memuat seluruh penduduk awal bulan ke memori.
5. [8055](https://github.com/OpenSID/premium/issues/8055) Perbaikan performa Rekap Vaksin Covid-19 memuat seluruh penduduk.
6. [8056](https://github.com/OpenSID/premium/issues/8056) Perbaikan performa N+1 luas per C-Desa.
7. [8057](https://github.com/OpenSID/premium/issues/8057) Perbaikan performa sinkron DTKS.
8. [8058](https://github.com/OpenSID/premium/issues/8058) Perbaikan performa resetHitStatis artikel (N+1 dan validasi persen).
9. [8059](https://github.com/OpenSID/premium/issues/8059) Perbaikan performa form Teks Berjalan memuat 500 artikel penuh.
10. [8060](https://github.com/OpenSID/premium/issues/8060) Perbaikan performa dropdown penduduk memuat relasi yang tidak dipakai.
11. [8061](https://github.com/OpenSID/premium/issues/8061) Perbaikan performa form KIA Stunting memuat daftar ibu yang tidak dipakai.
12. [8063](https://github.com/OpenSID/premium/issues/8063) Perbaikan performa gambar base64 per baris DataTable Pembangunan.
13. [8065](https://github.com/OpenSID/premium/issues/8065) Perbaikan ukuranFolder error pada symlink putus.
14. [8064](https://github.com/OpenSID/premium/issues/8064) Perbaikan filter Kelas Tanah (Persil) memuat semua persil dan opsi ganda.
15. [26](https://github.com/OpenSID/modul-api/issues/26) Memuat route API aplikasi mobile milik modul dari routes/mobile-api.php.
16. [8163](https://github.com/OpenSID/premium/issues/8163) Naikkan versi modul Pelanggan saat rilis dan catat SHA sumbernya.
17. [8112](https://github.com/OpenSID/premium/issues/8112) Semua tema pro bisa tampil dan diaktifkan sesuai pembelian di server SiapPakai.
18. [7570](https://github.com/OpenSID/premium/issues/7570) Publikasi aset tema, modul, dan filemanager memakai symlink, salin hanya sebagai fallback.





### REFAKTOR LARAVEL


1. [7506](https://github.com/OpenSID/premium/issues/7506) Refaktor Program Bantuan (bantuan, program-bantuan) ke Laravel native.
2. [7489](https://github.com/OpenSID/premium/issues/7489) Refaktor Wilayah Administratif (wilayah-administratif) ke Laravel native.
3. [7490](https://github.com/OpenSID/premium/issues/7490) Refaktor Identitas Desa (identitas-desa) ke Laravel native.
4. [7492](https://github.com/OpenSID/premium/issues/7492) Refaktor Status Desa (status-desa) ke Laravel native.
5. [7491](https://github.com/OpenSID/premium/issues/7491) Refaktor Pemerintah Desa (pemerintah-desa) ke Laravel native.
6. [7494](https://github.com/OpenSID/premium/issues/7494) Refaktor Penduduk bagian 1 (daftar, filter, statistik, cetak, ekspor) ke Laravel native.
7. [7495](https://github.com/OpenSID/premium/issues/7495) Refaktor Penduduk bagian 2 (biodata: tambah, ubah, detail, cetak biodata, foto bawaan) ke Laravel native.
8. [7496](https://github.com/OpenSID/premium/issues/7496) Refaktor Penduduk bagian 3 (dokumen penduduk) ke Laravel native.
9. [7497](https://github.com/OpenSID/premium/issues/7497) Refaktor Penduduk bagian 4 (lokasi tempat tinggal) ke Laravel native.
10. [7498](https://github.com/OpenSID/premium/issues/7498) Refaktor Penduduk bagian 5 (impor Excel/BIP) ke Laravel native dan hapus controller CI3 Penduduk.
11. [7499](https://github.com/OpenSID/premium/issues/7499) Refaktor Riwayat Mutasi Penduduk (peristiwa) ke Laravel native.
12. [7500](https://github.com/OpenSID/premium/issues/7500) Refaktor Calon Pemilih (calon-pemilih) dan Pemilihan ke Laravel native.
13. [7504](https://github.com/OpenSID/premium/issues/7504) Refaktor Data Suplemen (data-suplemen) ke Laravel native.
14. [7507](https://github.com/OpenSID/premium/issues/7507) Refaktor Peserta Bantuan (peserta-bantuan) ke Laravel native.
15. [7509](https://github.com/OpenSID/premium/issues/7509) Refaktor Pengaturan Surat (pengaturan-surat) ke Laravel native.
16. [7510](https://github.com/OpenSID/premium/issues/7510) Refaktor Cetak Surat (cetak-surat) ke Laravel native.
17. [7502](https://github.com/OpenSID/premium/issues/7502) Refaktor Keluarga (keluarga) ke Laravel native.
18. [7503](https://github.com/OpenSID/premium/issues/7503) Refaktor Rumah Tangga (rumah-tangga) ke Laravel native.
19. [7511](https://github.com/OpenSID/premium/issues/7511) Refaktor Arsip Layanan (arsip-layanan) ke Laravel native.
20. [8140](https://github.com/OpenSID/premium/issues/8140) Refaktor Pengaturan Surat Dinas (pengaturan-surat-dinas) ke Laravel native.
21. [7505](https://github.com/OpenSID/premium/issues/7505) Refaktor Kelompok & Lembaga (kelompok, kategori-kelompok, lembaga-desa, kategori-lembaga) ke Laravel native.
22. [8141](https://github.com/OpenSID/premium/issues/8141) Refaktor Cetak Surat Dinas (cetak-surat-dinas) ke Laravel native.
23. [7401](https://github.com/OpenSID/premium/issues/7401) Refaktor Permohonan Surat (permohonan-surat) ke Laravel native.
24. [8142](https://github.com/OpenSID/premium/issues/8142) Refaktor Arsip Surat Dinas (arsip-surat-dinas) ke Laravel native.
25. [8152](https://github.com/OpenSID/premium/issues/8152) Refaktor modul LayananMandiri dan pemindahan kelas pendukung.
