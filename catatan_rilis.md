Rilis versi 2612.2.0 ini berisi penambahan lampiran baru F-2.01A untuk surat keterangan kelahiran dan kematian baru sesuai Permendagri no 6 tahun 2026 dan perbaikan lainnya yang diminta oleh komunitas SID.



### FITUR



1. [#12128](https://github.com/OpenSID/OpenSID/issues/12128) Penambahan fitur indikator dan filter status dokumen pada daftar penduduk.
2. [#12192](https://github.com/OpenSID/OpenSID/issues/12192) Penambahan lampiran baru F-2.01A untuk surat keterangan kelahiran dan kematian baru sesuai Permendagri no 6 tahun 2026.
3. [#7966](https://github.com/OpenSID/premium/issues/7966) Penambahan halaman Direktori Komunitas (kelompok dan lembaga) pada tema Lestari.
4. [#12326](https://github.com/OpenSID/OpenSID/issues/12326) Penambahan lampiran F-2.03 (SPTJM Kebenaran Data Kelahiran) pada Surat Keterangan Kelahiran.
5. [#7965](https://github.com/OpenSID/premium/issues/7965) Penambahan panel aksesibilitas untuk pengguna disabilitas pada tema Lestari.
6. [#7967](https://github.com/OpenSID/premium/issues/7967) Penambahan halaman Lacak Layanan pada tema Lestari untuk cek status permohonan surat memakai kode permohonan.
7. [#12103](https://github.com/OpenSID/OpenSID/issues/12103) Penambahan kode isian Jenis Permohonan KTP pada lampiran F-1.21.
8. [#9741](https://github.com/OpenSID/OpenSID/issues/9741) Penambahan fitur Perangkat desa bisa rangkap 2 jabatan, jabatan utama dan PLT (jabatan sementara).




### BUG


1. [#12366](https://github.com/OpenSID/OpenSID/issues/12366) Perbaikan filter Tidak Aktif Kelompok dan Lembaga tidak menampilkan data dengan ketua berstatus meninggal.
2. [#12367](https://github.com/OpenSID/OpenSID/issues/12367) Perbaikan cetak Buku Lembaran memakai tahun unggah alih-alih tahun pengundangan.
3. [#12368](https://github.com/OpenSID/OpenSID/issues/12368) Perbaikan rincian Statistik Penduduk tidak sesuai dengan angka di tabel.
4. [#12370](https://github.com/OpenSID/OpenSID/issues/12370) Perbaikan perkiraan lahir tetap terkunci setelah ibu diganti pada form KIA.
5. [#12369](https://github.com/OpenSID/OpenSID/issues/12369) Perbaikan Rincian Program Bantuan kosong padahal Jumlah Peserta di daftar program terisi.
6. [#8262](https://github.com/OpenSID/premium/issues/8262) Perbaikan pratinjau surat error 500 "Undefined array key nik" saat Lanjut diklik sebelum data penduduk dimuat.
7. [#8257](https://github.com/OpenSID/premium/issues/8257) Perbaikan halaman Peta error 500 saat belum ada wilayah yang punya peta.
8. [#12379](https://github.com/OpenSID/OpenSID/issues/12379) Perbaikan pamong menerima tanggal SK sebelum tanggal lahir dan masa jabatan negatif.
9. [#12380](https://github.com/OpenSID/OpenSID/issues/12380) Perbaikan pencarian Teks Berjalan tidak menyaring data.
10. [#12388](https://github.com/OpenSID/OpenSID/issues/12388) Perbaikan validasi nomor C-Desa duplikat.
11. [#12455](https://github.com/OpenSID/OpenSID/issues/12455) Perbaikan popup tanggal lahir tidak valid selalu muncul saat mengisi tanggal lahir penduduk.





### KEAMANAN


1. [#8328](https://github.com/OpenSID/premium/issues/8328) Perbaikan nilai url_surat yang disisipkan mentah ke query penomoran surat per jenis — menutup error 500 dan celah SQL injection laten saat url_surat mengandung tanda kutip.
2. [#8193](https://github.com/OpenSID/premium/issues/8193) Verifikasi sha256 dan tanda tangan paket modul dari Layanan sebelum dipasang.
3. [#8233](https://github.com/OpenSID/premium/issues/8233) Pemeriksaan jenis berkas, dotfile, dan fungsi berbahaya pada paket modul.
4. [#8195](https://github.com/OpenSID/premium/issues/8195) Penguncian folder modul setelah terpasang dan penjagaan berkas inti saat pasang, perbarui, dan migrasi modul.
5. [#8235](https://github.com/OpenSID/premium/issues/8235) Jalankan pemeriksaan paket modul di staging ModulePackageExtractor.



### TEKNIS


1. [#8263](https://github.com/OpenSID/premium/issues/8263) Pemeriksaan nilai yang bisa null belum ada di PHPStan dan discovery refaktor, sehingga error 500 lolos ke rilis.
2. [#8247](https://github.com/OpenSID/premium/issues/8247) Audit dan perbaikan kesiapan cetak surat (tanpa & dengan lampiran) untuk konversi native Laravel.
3. [#8295](https://github.com/OpenSID/premium/issues/8295) Standarisasi aturan validasi unique/exists per desa di FormRequest.
4. [#8273](https://github.com/OpenSID/premium/issues/8273) URL CSS/JS inti dan aset modul memakai hash isi berkas agar tidak tertahan cache.
5. [#8216](https://github.com/OpenSID/premium/issues/8216) Optimasi konsolidasi gabungan dan pembersihan tanggal nol pada desa baru.
6. [#8304](https://github.com/OpenSID/premium/issues/8304) Ganti ci_route('lapak') dengan url('lapak') di PetaRepository.
7. [#12227](https://github.com/OpenSID/OpenSID/issues/12227) Perbaikan tampilan tidak responsif di layar HP pada bagan Struktur Organisasi dan tombol Data Statistik tema Palanta, tombol Resize Gambar di Optimasi Gambar, serta tab Statistik beranda tema Lestari.
8. [#8285](https://github.com/OpenSID/premium/issues/8285) Perbaikan Tema Pro tanpa `kategori` di theme.json yang dianggap gratis sehingga bisa diaktifkan tanpa pesanan.
9. [#7964](https://github.com/OpenSID/premium/issues/7964) Hapus tampilan klasik dari tema Lestari sehingga hanya memakai tampilan modern.
10. [#8318](https://github.com/OpenSID/premium/issues/8318) Validator tema, skema theme.json dan panduan pengembang tema.
11. [#8286](https://github.com/OpenSID/premium/issues/8286) Perbaikan teks Persetujuan Penggunaan di versi Premium masih menyebut "gratis" dan Lisensi GPL V3.
12. [#8336](https://github.com/OpenSID/premium/issues/8336) Penyeragaman tampilan admin di layar mobile (pemuatan DataTables, tombol Tinjau PDF versi HP, dan perilaku tombol Batal).
13. [#8040](https://github.com/OpenSID/premium/issues/8040) Mock TTE untuk simulasi alur dan tampilan Tanda Tangan Elektronik di instalasi demo.
14. [#86](https://github.com/OpenSID/tema-lestari/issues/86) Selaraskan versi dan thumbnail tema Lestari ke 2612.0.0.



### REFAKTOR LARAVEL


1. [#8171](https://github.com/OpenSID/premium/issues/8171) Refaktor Login, Logout & Verifikasi Dua Langkah admin (siteman, siteman/auth, siteman/logout, siteman/two-factor-auth) ke Laravel native.
2. [#8173](https://github.com/OpenSID/premium/issues/8173) Refaktor Lupa & Reset Kata Sandi admin (siteman) ke Laravel native.
3. [#8172](https://github.com/OpenSID/premium/issues/8172) Refaktor Login OTP admin (siteman/otp) ke Laravel native.
4. [#8207](https://github.com/OpenSID/premium/issues/8207) Pisahkan autentikasi halaman Periksa dari siteman memakai middleware bawaan Laravel.
