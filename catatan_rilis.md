Rilis versi 2612.0.0 ini berisi tentang penambahan fitur indeks desa publik dan perbaikan lainnya yang diminta oleh komunitas SID.



### FITUR


1. [#7842](https://github.com/OpenSID/premium/issues/7842) Penambahan halaman detail produk hukum desa pada tema Lestari dan feed produk hukum untuk Portal JDIHN.
2. [#8653](https://github.com/OpenSID/OpenSID/issues/8653) Penambahan fitur indeks desa publik.
3. [#7843](https://github.com/OpenSID/premium/issues/7843) Penambahan halaman JDIH Kabupaten pada tema Lestari berisi tautan ke portal JDIH kabupaten dan daftar dokumen kabupaten dari berkas JSON berformat JDIHN.



### KEAMANAN


1. [#12173](https://github.com/OpenSID/OpenSID/issues/12173) Perbaikan eskalasi hak akses melalui pengelolaan pengguna dan grup pengguna.
2. [#7421](https://github.com/OpenSID/premium/issues/7421) Blokir query database dari dalam render view tema.



### BUG


1. [#12168](https://github.com/OpenSID/OpenSID/issues/12168) Perbaikan error tinjau surat saat gunakan kop berupa image.
2. [#12143](https://github.com/OpenSID/OpenSID/issues/12143) Perbaikan hapus data penduduk error 500 karena foreign key ke tweb_penduduk tidak CASCADE.
3. [#12179](https://github.com/OpenSID/OpenSID/issues/12179) Perbaikan aktivasi tema Pro/Premium tidak nempel — tampilan publik balik ke Esensi dan setting ikut revert.
4. [#12174](https://github.com/OpenSID/OpenSID/issues/12174) Perbaikan logo kembali ke default opensid ketika akses menu identitas desa/lokasi kantor desa.
5. [#12199](https://github.com/OpenSID/OpenSID/issues/12199) Perbaikan nformasi tema yang aktif tidak sesuai, pada pengaturan yang aktif adalah silir, tapi aktual website menggunakan batuah.
6. [#12180](https://github.com/OpenSID/OpenSID/issues/12180) Perbaikan pengguna aktif tidak muncul di filter aktif maupun tidak aktif (jumlah filter tidak cocok).
7. [#12207](https://github.com/OpenSID/OpenSID/issues/12207) Perbaikan pemilih tahun di Rincian Realisasi keuangan berpindah ke halaman Grafik karena parameter jenis laporan hilang.
8. [#12191](https://github.com/OpenSID/OpenSID/issues/12191) Perbaikan error kolom config.pamong_id dan crash data subjek desa pada analisis.
9. [#12214](https://github.com/OpenSID/OpenSID/issues/12214) Perbaikan marker kantor di peta selalu berlabel 'Kantor Desa'.
10. [#12178](https://github.com/OpenSID/OpenSID/issues/12178) Perbaikan Logo tidak tampil pada surat ketika logo desa masih default.
11. [#12198](https://github.com/OpenSID/OpenSID/issues/12198) Perbaikan gagal aktivasi tema padahal desa sudah memiliki langganan tema pro tersebut.
12. [#12201](https://github.com/OpenSID/OpenSID/issues/12201) Perbaikan nama pemohon di form cetak surat tidak berubah setelah biodata diubah lewat modal.
13. [#12193](https://github.com/OpenSID/OpenSID/issues/12193) Perbaikan unggah berkas lebih dari 2 MB di File Manager gagal.
14. [#12206](https://github.com/OpenSID/OpenSID/issues/12206) Perbaikan lupa PIN Layanan Mandiri via Telegram selalu gagal dengan pesan "Via wajib diisi."
15. [#7768](https://github.com/OpenSID/premium/issues/7768) Perbaiki aset bawaan assets/ dan salin simbol bawaan yang gagal sejak path pindah ke public/.
16. [#12216](https://github.com/OpenSID/OpenSID/issues/12216) Perbaikan data pemohon non-warga kosong di halaman Periksa Surat, padahal data sudah tersimpan.
17. [#7854](https://github.com/OpenSID/premium/issues/7854) Perbaikan login admin HTTP 500 pada instalasi tanpa modul Anjungan.
18. [#12205](https://github.com/OpenSID/OpenSID/issues/12205) Perbaikan breadcrumb Laporan APBDes salah dan opsi tahun tidak terurut.
19. [#12211](https://github.com/OpenSID/OpenSID/issues/12211) Perbaikan tampilan versi tema di informasi tema di menu tema tidak sesuai dengan versi asli.
20. [#12202](https://github.com/OpenSID/OpenSID/issues/12202) Perbaikan tautan cetak surat PDF di Arsip Layanan Mandiri mengarah ke login admin untuk surat Konsep.
21. [#12218](https://github.com/OpenSID/OpenSID/issues/12218) Perbaikan login layanan mandiri menampilkan error 500 ketika pin pengguna masih menggunakan enkripsi md5.
22. [#12221](https://github.com/OpenSID/OpenSID/issues/12221) Perbaikan pencarian grup kontak menghasilkan HTTP 500.
23. [#12222](https://github.com/OpenSID/OpenSID/issues/12222) Perbaikan tautan tanda terima pada form Ubah Ekspedisi membuka halaman 404.
24. [#12219](https://github.com/OpenSID/OpenSID/issues/12219) Perbaikan dropdown Tahun APBDes di Pengaturan Keuangan menampilkan tiap tahun berulang.
25. [#12223](https://github.com/OpenSID/OpenSID/issues/12223) Perbaikan halaman Pengguna error 500 saat login OTP dan OTP pengguna aktif.
26. [#12224](https://github.com/OpenSID/OpenSID/issues/12224) Perbaikan eror salin surat dinas dengan nama yang sudah ada yang menghasilkan HTTP 500.
27. [#12225](https://github.com/OpenSID/OpenSID/issues/12225) Perbaikan impor Suplemen dan RTM error 500 saat berkas XLS diunggah.
28. [#12226](https://github.com/OpenSID/OpenSID/issues/12226) Perbaikan mengurutkan status pendaftar Layanan Mandiri menghasilkan HTTP 500.
29. [#12246](https://github.com/OpenSID/OpenSID/issues/12246) Perbaikan error missing tahun parameter  api.idm route saat membuka halaman Status IDM tanpa tahun.
30. [#12230](https://github.com/OpenSID/OpenSID/issues/12230) Perbaikan typo "Data Data Suplemen" di /suplemen.
31. [#12233](https://github.com/OpenSID/OpenSID/issues/12233) Perbaikan iconegrigi pengaturan pembangunan hilang (modal Pengaturan Pembangunan tidak bisa dibuka).
32. [#12238](https://github.com/OpenSID/OpenSID/issues/12238) Perbaikan toggle mata di Ganti PIN membuka semua field PIN sekaligus.
33. [#12232](https://github.com/OpenSID/OpenSID/issues/12232) Perbaikan surat konsep terhapus setelah klik Tinjau PDF.
34. [#12240](https://github.com/OpenSID/OpenSID/issues/12240) Perbaikan lampiran F-2.01 dan F-2.01-A Surat Keterangan Kelahiran: jenis kelamin anak tidak tercentang.
35. [#12234](https://github.com/OpenSID/OpenSID/issues/12234) Perbaikan nama pengguna tidak tampil di header admin, hanya avatar.
36. [#12239](https://github.com/OpenSID/OpenSID/issues/12239) Perbaikan validasi form surat Layanan Mandiri yang ter-bypass sehingga isian wajib kosong tetap terkirim.
37. [#12241](https://github.com/OpenSID/OpenSID/issues/12241) Perbaikan nomor urut duplikat yang lolos tersimpan di Surat Masuk dan Surat Keluar.
38. [#12242](https://github.com/OpenSID/OpenSID/issues/12242) Perbaikan filter Posyandu tidak diterapkan pada total rumah tangga 1.000 HPK di Scorecard.
39. [#12244](https://github.com/OpenSID/OpenSID/issues/12244) Perbaikan rincian Akta Kematian kelompok umur 50–54 memuat penduduk yang meninggal pada usia 47.
40. [#12235](https://github.com/OpenSID/OpenSID/issues/12235) Perbaikan hapus kepala keluarga menghapus seluruh KK tanpa peringatan.
41. [#12237](https://github.com/OpenSID/OpenSID/issues/12237) Perbaikan logout Layanan Mandiri via GET tanpa konfirmasi.
42. [#12236](https://github.com/OpenSID/OpenSID/issues/12236) Perbaikan ubah Hubungan Dalam Keluarga menimpa Status Perkawinan serta menghapus akta dan tanggal perkawinan.
43. [#12231](https://github.com/OpenSID/OpenSID/issues/12231) Perbaikan typo nama bidang dan sub bidang template APBDes di keuangan manual.
44. [#7834](https://github.com/OpenSID/premium/issues/7834) Perbaikan tabel keuangan lama (keuangan_manual_rinci, keuangan_manual_rinci_tpl, keuangan_ta_rab_rinci) tertinggal di DB hasil update, tidak ada di instalasi baru.
45. [#12245](https://github.com/OpenSID/OpenSID/issues/12245) Perbaikan statistik akta kelahiran menghitung tanda strip sebagai nomor akta.
46. [#84](https://github.com/OpenSID/tema-lestari/issues/84) Perbaikan tampilan menu lapak pada Tema Lestari.
47. [#12217](https://github.com/OpenSID/OpenSID/issues/12217) Perbaikan tautan donasi dan forum yang mati serta informasi lisensi di panel Informasi admin.
48. [#85](https://github.com/OpenSID/tema-lestari/issues/85) Perbaikan tautan Tema Lestari ke halaman yang menunya belum terdaftar.
49. [#7931](https://github.com/OpenSID/premium/issues/7931) Perbaikan unggah berkas selalu gagal "Anda tidak memilih berkas untuk diunggah" pada 7 form admin hasil refaktor Laravel.
50. [#7932](https://github.com/OpenSID/premium/issues/7932) Perbaikan tambah Pengurus (Pemerintah Desa) tetap menyimpan data pamong walaupun unggah foto gagal.






### TEKNIS

1. [#7663](https://github.com/OpenSID/premium/issues/7663)  Optimasi unit test menghindari muat ulang schema.sql pada test migrasi yang menjalankan DDL.
2. [#7829](https://github.com/OpenSID/premium/issues/7829) Update tema Lestari pada opensid premium.
3. [#12163](https://github.com/OpenSID/OpenSID/issues/12163) Sinkronisasi tema bawaan cukup 3 perintah, tanpa baseline.
4. [#12209](https://github.com/OpenSID/OpenSID/issues/12209) Batasi pilihan tahun IDM hanya 2021–2024 karena tahun 2025 ke atas memakai Indeks Desa.
5. [#7781](https://github.com/OpenSID/premium/issues/7781) Perbaiki peringatan token pelanggan kosong atau tidak valid.
6. [#7916](https://github.com/OpenSID/premium/issues/7916) Setup AI agent bersama (AGENTS.md dan .claude/) untuk Claude Code dan opencode.



### TEKNIS REFAKTOR LARAVEL


1. [#7566](https://github.com/OpenSID/premium/issues/7566) Refaktor Notifikasi & Profil Pengguna (notif, notifikasi, pengguna (profil)) ke Laravel native.
2. [#7547](https://github.com/OpenSID/premium/issues/7547) Refaktor Daftar Persil (persil) ke Laravel native.
3. [#7557](https://github.com/OpenSID/premium/issues/7557) Refaktor Pengaturan Modul ke Laravel native.
4. [#7523](https://github.com/OpenSID/premium/issues/7523) Refaktor Buku Tanah Kas Desa, Tanah di Desa & Inventaris Kekayaan (buku-tanah-kas-desa, buku-tanah-di-desa, buku-inventaris-dan-kekayaan-desa).
5. [#7520](https://github.com/OpenSID/premium/issues/7520) Refaktor Produk Hukum (produk-hukum).
6. [#7567](https://github.com/OpenSID/premium/issues/7567) Refaktor Sinkronisasi OpenDK (sinkronisasi-opendk).
7. [#7525](https://github.com/OpenSID/premium/issues/7525) Refaktor Buku Administrasi Pembangunan (3 buku + Kader) (administrasi-pembangunan, bumindes-*)
8. [#7560](https://github.com/OpenSID/premium/issues/7560) Refaktor Grup Pengguna (pengaturan-grup).
9. [#7559](https://github.com/OpenSID/premium/issues/7559) Refaktor Pengguna.
10. [#7558](https://github.com/OpenSID/premium/issues/7558) Refaktor Pengaturan Aplikasi.
11. [#7536](https://github.com/OpenSID/premium/issues/7536) Refaktor Pengaturan Web (pengaturan-web).
12. [#7552](https://github.com/OpenSID/premium/issues/7552) Refaktor Daftar Kontak & Grup Kontak (daftar-kontak, grup-kontak).
13. [#7521](https://github.com/OpenSID/premium/issues/7521) Refaktor Informasi Publik (informasi-publik).
14. [#7522](https://github.com/OpenSID/premium/issues/7522) Refaktor Buku Administrasi Umum (Ekspedisi, Lembaran & Berita Desa, Arsip Desa) (administrasi-umum, buku-eskpedisi, buku-lembaran-dan-berita-desa, arsip-desa).
15. [#7528](https://github.com/OpenSID/premium/issues/7528) Refaktor Widget (widget).
16. [#7564](https://github.com/OpenSID/premium/issues/7564) Refaktor Paket Tambahan, Shortcut & OTP (paket-tambahan, shortcut).
17. [#7554](https://github.com/OpenSID/premium/issues/7554) Refaktor Pengaduan (pengaduan).
18. [#7531](https://github.com/OpenSID/premium/issues/7531) Refaktor Galeri (galeri).
19. [#7555](https://github.com/OpenSID/premium/issues/7555) Refaktor Beranda admin (beranda, tanpa menu).
20. [#7561](https://github.com/OpenSID/premium/issues/7561) Refaktor Database (database).
21. [#7553](https://github.com/OpenSID/premium/issues/7553) Refaktor Pembangunan (pembangunan).
22. [#7537](https://github.com/OpenSID/premium/issues/7537) Refaktor Sinergi Program (sinergi-program).
23. [#7518](https://github.com/OpenSID/premium/issues/7518) Refaktor Surat Masuk & Surat Keluar (surat-masuk, surat-keluar).
24. [#7524](https://github.com/OpenSID/premium/issues/7524) Refaktor Buku Administrasi Penduduk (5 buku) (administrasi-penduduk, buku-*).
25. [#7516](https://github.com/OpenSID/premium/issues/7516) Refaktor Laporan Kelompok Rentan (laporan-kelompok-rentan).
26. [#7519](https://github.com/OpenSID/premium/issues/7519) Refaktor Klasifikasi Surat (klasifikasi-surat).
27. [#7545](https://github.com/OpenSID/premium/issues/7545) Refaktor Keuangan Laporan (keuangan/laporan).
28. [#7548](https://github.com/OpenSID/premium/issues/7548) Refaktor C Desa (c-desa).
29. [#7551](https://github.com/OpenSID/premium/issues/7551) Refaktor Kirim Pesan (SMS) (kirim-pesan).
30. [#7549](https://github.com/OpenSID/premium/issues/7549) Refaktor Inventaris (6 jenis + mutasi) (inventaris, inventaris-*).
31. [#7546](https://github.com/OpenSID/premium/issues/7546) Refaktor Keuangan: Input Data Manual (input-data).
32. [#7533](https://github.com/OpenSID/premium/issues/7533) Refaktor Teks Berjalan (teks-berjalan).
33. [#7542](https://github.com/OpenSID/premium/issues/7542) Refaktor Vaksin Covid-19 (vaksin).
34. [#7517](https://github.com/OpenSID/premium/issues/7517) Refaktor Laporan APBDes (laporan-apbdes) dan Laporan Penduduk (laporan-penduduk).
35. [#7541](https://github.com/OpenSID/premium/issues/7541) Refaktor Covid-19 (Pendataan & Pemantauan) (pendataan, pemantauan).
36. [#7543](https://github.com/OpenSID/premium/issues/7543) Refaktor Stunting (stunting).
37. [#7544](https://github.com/OpenSID/premium/issues/7544) Refaktor DTKS (dtks).
38. [#7514](https://github.com/OpenSID/premium/issues/7514) Refaktor Statistik Kependudukan (statistik-kependudukan).
39. [#7563](https://github.com/OpenSID/premium/issues/7563) Refaktor QR Code & Optimasi Gambar (qrcode, optimasi-gambar).
40. [#7538](https://github.com/OpenSID/premium/issues/7538) Refaktor Tema (theme).
41. [#7535](https://github.com/OpenSID/premium/issues/7535) Refaktor Pengunjung (pengunjung).
42. [#7530](https://github.com/OpenSID/premium/issues/7530) Refaktor Komentar (komentar). 
43. [#7532](https://github.com/OpenSID/premium/issues/7532) Refaktor Media Sosial (media-sosial).
44. [#7529](https://github.com/OpenSID/premium/issues/7529) Refaktor Menu & Kategori (menu, kategori).
45. [#7414](https://github.com/OpenSID/premium/issues/7414) Analisis adopsi nwidart/laravel-modules untuk refaktor modul ke Laravel-native (modul CI3 tetap berjalan).
46. [#7515](https://github.com/OpenSID/premium/issues/7515) Refaktor Laporan Bulanan.
47. [#7550](https://github.com/OpenSID/premium/issues/7550) Refaktor Laporan Inventaris (laporan-inventaris) + hapus Api_inventaris.
48. [#7474](https://github.com/OpenSID/premium/issues/7474) Sederhanakan resolusi AdminModul dan ambil fallback controller dari prefix nama route.
49. [#7527](https://github.com/OpenSID/premium/issues/7527) Refaktor Artikel & Slider (artikel, slider).
50. [#7540](https://github.com/OpenSID/premium/issues/7540)  Refaktor Pengaturan Peta (lokasi, garis, area, tipe, simbol) (pengaturan-peta, plan, point, garis, line, area, polygon, simbol).
51. [#7539](https://github.com/OpenSID/premium/issues/7539) Refaktor Peta (gis).
52. [#7562](https://github.com/OpenSID/premium/issues/7562) Refaktor Info Sistem (info-sistem).
