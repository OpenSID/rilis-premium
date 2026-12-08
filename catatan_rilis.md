Rilis versi 2612.0.2 ini berisi [untuk diisi] dan perbaikan lainnya yang diminta oleh komunitas SID.



### BUG


1. [#12258](https://github.com/OpenSID/OpenSID/issues/12258) Perbaikan unduh tema dari bursa gagal karena helper CI3 delete_files() tidak tersedia di Laravel.
2. [#12250](https://github.com/OpenSID/OpenSID/issues/12250) Perbaikan cetak arsip dokumen melalui sub menu arsip desa di menu buku administrasi desa eror 404.
3. [12261](https://github.com/OpenSID/OpenSID/issues/12261) Perbaikan halaman peta berhenti dengan error "coordinates must contain numbers" bila ada data koordinat yang tidak valid.
4. [7974](https://github.com/OpenSID/premium/issues/7974) Perbaikan beranda admin 500 di hosting dengan open_basedir: ShortcutModule memeriksa file di folder Modules/ sebagai direktori.
5. [7714](https://github.com/OpenSID/premium/issues/7714) Perbaikan halaman instalasi awal HTTP 500 "Database connection [] not configured" saat database belum dikonfigurasi.
6. [12252](https://github.com/OpenSID/OpenSID/issues/12252) Perbaikan identitas kepala RTM kosong pada peserta bantuan.
7. [12254](https://github.com/OpenSID/OpenSID/issues/12254) Perbaikan verifikasi email selalu gagal — site_url() tidak terdefinisi di template email.
8. [12255](https://github.com/OpenSID/OpenSID/issues/12255) Perbaikan beranda admin 500 saat info rilis terbaru gagal diambil.
9. [12262](https://github.com/OpenSID/OpenSID/issues/12262) Perbaikan jenis kelamin peserta bantuan sasaran Rumah Tangga tampil angka di daftar peserta.
10. [12247](https://github.com/OpenSID/OpenSID/issues/12247) Perbaikan total statistik kepemilikan KIA melebihi jumlah penduduk usia 0–16 tahun.
11. [7923](https://github.com/OpenSID/premium/issues/7923) Perbaikan login admin dan form CI3 ditolak CSRF (403) bila provider memakai facade View saat boot, karena extendViewInstance() mengganti view factory.
12. [7989](https://github.com/OpenSID/premium/issues/7989) Perbaikan log ERROR "Error loading theme security config" yang muncul setiap kali halaman instalasi dibuka sebelum database dikonfigurasi.
13. [7484](https://github.com/OpenSID/premium/issues/7484) Perbaikan tambah Rumah Tangga Kolektif tidak menghubungkan kepala keluarga ke rumah tangga yang dibuat.
14. [7994](https://github.com/OpenSID/premium/issues/7994) Perbaikan kepala keluarga hasil Tambah Rumah Tangga Kolektif sebelumnya tetap tidak terhubung ke rumah tangganya.
15. [7995](https://github.com/OpenSID/premium/issues/7995) Perbaikan nomor rumah tangga dari Tambah Rumah Tangga Kolektif dihitung dengan Rtm::max('no_kk') sehingga bisa bentrok atau tidak sesuai format.
16. [7485](https://github.com/OpenSID/premium/issues/7485) Perbaikan notifikasi permohonan surat dikirim memakai id permohonan sebagai id penduduk.
17. [8030](https://github.com/OpenSID/premium/issues/8030) Perbaikan  impor penduduk gagal bila kolom lat/lng terisi karena config_id tabel tweb_penduduk_map tidak terisi.
18. [7486](https://github.com/OpenSID/premium/issues/7486) Perbaikan aksi Kembalikan surat di Arsip Layanan tetap menampilkan "Berhasil dikembalikan" padahal prosesnya gagal.
19. [12259](https://github.com/OpenSID/OpenSID/issues/12259) Perbaikan pencarian NIK dan nama anggota kelompok/lembaga tidak menemukan data.
20. [12263](https://github.com/OpenSID/OpenSID/issues/12263) Perbaikan isian dokumen Kelompok/Lembaga hilang saat validasi URL gagal.
21. [8001](https://github.com/OpenSID/premium/issues/8001) Perbaikan beranda galat 500 "Tema mengambil data langsung dari database" karena kategori artikel headline tidak dimuat.
22. [12271](https://github.com/OpenSID/OpenSID/issues/12271) Perbaikan tombol source code editor template surat tidak terjangkau di tampilan mobile.
23. [12266](https://github.com/OpenSID/OpenSID/issues/12266) Perbaikan navbar admin terbelah dua baris di layar mobile.
24. [8004](https://github.com/OpenSID/premium/issues/8004) Perbaikan ubah program bantuan sasaran Keluarga yang sudah berpeserta mengosongkan pilihan Penerima.
25. [8005](https://github.com/OpenSID/premium/issues/8005) Perbaikan bersihkan data peserta tidak valid menampilkan peserta desa lain.
26. [8006](https://github.com/OpenSID/premium/issues/8006) Perbaikan program bantuan OpenKab (config_id kosong) masih dapat dihapus dan diubah dari desa.
27. [8007](https://github.com/OpenSID/premium/issues/8007) Perbaikan tombol ekspor program bantuan OpenKab tidak pernah dinonaktifkan.
28. [8009](https://github.com/OpenSID/premium/issues/8009) Perbaikan unduh kartu peserta program bantuan mengalihkan ke halaman yang tidak ada.
29. [8010](https://github.com/OpenSID/premium/issues/8010) Perbaikan keterangan program bantuan ter-encode berulang setiap kali disimpan.
30. [8012](https://github.com/OpenSID/premium/issues/8012) Perbaikan endpoint Bersihkan Data Peserta error 500 bila dikirim tanpa data terpilih.
31. [8013](https://github.com/OpenSID/premium/issues/8013) Perbaikan teks halaman Bersihkan Data Peserta menyebut data telah dihapus sebelum dihapus.
32. [8014](https://github.com/OpenSID/premium/issues/8014) Perbaikan notifikasi ekspor program bantuan tanpa peserta dan hasil bersihkan data tidak tampil.
33. [12268](https://github.com/OpenSID/OpenSID/issues/12268) Perbaikan migrasi 2026050171 gagal memasang foreign key artikel ke kategori karena tipe kolom tidak cocok.
34. [8011](https://github.com/OpenSID/premium/issues/8011) Perbaikan ringkasan impor program bantuan tidak tampil dan impor tanpa ganti data membuat program duplikat.
35. [12272](https://github.com/OpenSID/OpenSID/issues/12272) Perbaikan pencarian tabel Arsip tidak memfilter, tabel tetap menampilkan semua entri.
36. [12267](https://github.com/OpenSID/OpenSID/issues/12267) Perbaikan restore database menghilangkan view sehingga halaman yang memakainya galat.
37. [12277](https://github.com/OpenSID/OpenSID/issues/12277) Perbaikan error 500 di Info Sistem setelah semua file log dihapus.
38. [12278](https://github.com/OpenSID/OpenSID/issues/12278) Perbaikan progres dokumentasi pembangunan menerima nilai di atas 100%.
37. [12276](https://github.com/OpenSID/OpenSID/issues/12276) Perbaikan pagu revisi tetap tampil setelah dokumentasi 100% dihapus.
38. [8002](https://github.com/OpenSID/premium/issues/8002) Perbaikan /first/artikel yang galat 500 dengan redirect permanen ke beranda.
39. [12270](https://github.com/OpenSID/OpenSID/issues/12270) Perbaikan halaman Menu Belum Aktif error 500 pada tema tanpa view menu_not_active.
40. [12273](https://github.com/OpenSID/OpenSID/issues/12273) Perbaikan nomor KK tercetak dua kali dan data bergeser pada cetak Laporan Analisis.
41. [12269](https://github.com/OpenSID/OpenSID/issues/12269) Perbaikan tag HTML mentah pada pesan validasi komentar artikel.
42. [12274](https://github.com/OpenSID/OpenSID/issues/12274) Perbaikan kolom Potongan pada cetak Produk Lapak menampilkan potongan persen sebagai rupiah.
43. [12275](https://github.com/OpenSID/OpenSID/issues/12275) Perbaikan Buku Induk Penduduk menampilkan JANDA/DUDA untuk status perkawinan yang belum diisi.
44. [12279](https://github.com/OpenSID/OpenSID/issues/12279) Perbaikan nomor Anggota 0 dan negatif diterima di anggota Kelompok/Lembaga.
45. [12280](https://github.com/OpenSID/OpenSID/issues/12280) Perbaikan pencarian Daftar Peserta Bantuan tidak mencari kolom nama penduduk.
46. [12282](https://github.com/OpenSID/OpenSID/issues/12282) Perbaikan filter kosong pada API membuat tabel tema tampil 0 entri.
47. [12284](https://github.com/OpenSID/OpenSID/issues/12284) Perbaikan artikel terjadwal/nonaktif tidak konsisten antara daftar dan halaman detail.
48. [12285](https://github.com/OpenSID/OpenSID/issues/12285)  Perbaikan hasil cetak Laporan Inventaris tanpa baris Total.
49. [12286](https://github.com/OpenSID/OpenSID/issues/12286) Perbaikan kolom KET. terdorong keluar pratinjau cetak anggota Kelompok/Lembaga.
50. [12288](https://github.com/OpenSID/OpenSID/issues/12288) Perbaikan anak di atas enam tahun masih dapat dipilih sebagai sasaran PAUD.
51. [12265](https://github.com/OpenSID/OpenSID/issues/12265) Perbaikan backup database gagal dibuat di SiapPakai (PKS).





### KEAMANAN

1. [6919](https://github.com/OpenSID/premium/issues/6919) Menutup celah IDOR hapus anggota Rumah Tangga dengan validasi kepemilikan RTM.
2. [7482](https://github.com/OpenSID/premium/issues/7482) Perbaikan pengecekan izin isCan yang hilang pada aksi ubah (Wilayah, Keluarga, Surat, Surat Dinas).
3. [8041](https://github.com/OpenSID/premium/issues/8041) Perbaikan izin aksi tulis pada route Laravel hanya dijaga hak baca.
4. [8042](https://github.com/OpenSID/premium/issues/8042) Menutup celah SQL injection pada filter Buku Induk dan modul Analisis, login e-KTP Kehadiran tanpa kredensial, serta akses dokumen penduduk dan kolom artikel.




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





### REFAKTOR LARAVEL


1. [7506](https://github.com/OpenSID/premium/issues/7506) Refaktor Program Bantuan (bantuan, program-bantuan) ke Laravel native.
2. [7489](https://github.com/OpenSID/premium/issues/7489) Refaktor Wilayah Administratif (wilayah-administratif) ke Laravel native.
3. [7490](https://github.com/OpenSID/premium/issues/7490) Refaktor Identitas Desa (identitas-desa) ke Laravel native.
4. [7492](https://github.com/OpenSID/premium/issues/7492) Refaktor Status Desa (status-desa) ke Laravel native.
5. [7491](https://github.com/OpenSID/premium/issues/7491) Refaktor Pemerintah Desa (pemerintah-desa) ke Laravel native.