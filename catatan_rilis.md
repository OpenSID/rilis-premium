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




### KEAMANAN

1. [6919](https://github.com/OpenSID/premium/issues/6919) Menutup celah IDOR hapus anggota Rumah Tangga dengan validasi kepemilikan RTM.
2. [7482](https://github.com/OpenSID/premium/issues/7482) Perbaikan pengecekan izin isCan yang hilang pada aksi ubah (Wilayah, Keluarga, Surat, Surat Dinas).




### TEKNIS


1. [#7979](https://github.com/OpenSID/premium/issues/7979) Beralih dari PHP-CS-Fixer ke Laravel Pint untuk standar gaya kode.
2. [#12260](https://github.com/OpenSID/OpenSID/issues/12260) Pemeriksaan helper CI3 belum menjangkau kode Laravel-native modul dan view, serta materi agen belum memuat pelajaran bug pasca refaktor.
3. [8033](https://github.com/OpenSID/premium/issues/8033) Perbaikan beranda admin menjalankan query setting_aplikasi dan pencarian super admin berulang kali dalam satu request (N+1).