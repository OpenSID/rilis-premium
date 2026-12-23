<?php defined('BASEPATH') || exit('No direct script access allowed'); ?>

<?php
$baris = static fn (string $label, $nilai): string => '<tr><td colspan="13">'.$label.'</td><td class="kanan">:</td><td colspan="34" class="isi">'.$nilai.'&nbsp;</td></tr>';
$titik = static fn ($nilai, string $kosong = '........................') => $nilai === null || $nilai === '' ? $kosong : $nilai;
$tempatTanggal = static fn ($tempat, $tanggal): string => trim($tempat.', '.tgl_indo($tanggal, ''), ', ');
?>

<style type="text/css">
    <?php include PUBLICPATH.'/assets/css/lampiran-surat.css'; ?>
    table.disdukcapil td.isi {
        border-bottom: 1px dotted #000000;
    }
</style>

<page orientation="portrait" format="210x330" style="font-size: 12pt">

    <table id="kode" align="right">
        <tr><td><strong style="font-size: 12pt;">F-2.03</strong></td></tr>
    </table>

    <p style="margin-top: 30px;">
        <strong style="font-size: 13pt;">SURAT PERNYATAAN TANGGUNGJAWAB MUTLAK (SPTJM)<br>
        KEBENARAN DATA KELAHIRAN</strong>
    </p>

    <table class="disdukcapil" style="margin-top: 10px; border: 0px;">
        <col span="48" style="width: 2.0833%;">
        <tr><td colspan="48">Saya yang bertandatangan dibawah ini:</td></tr>
        <?= $baris('Nama', $input['nama_pelapor'] ?? ''); ?>
        <?= $baris('NIK', $input['nik_pelapor'] ?? ''); ?>
        <?= $baris('Tempat/tanggal lahir', $tempatTanggal($input['tempat_lahir_pelapor'] ?? '', $input['tanggal_lahir_pelapor'] ?? '')); ?>
        <?= $baris('Pekerjaan', $input['pekerjaanpelapor'] ?? ''); ?>
        <?= $baris('Alamat', $input['alamat_pelapor'] ?? ''); ?>
    </table>

    <table class="disdukcapil" style="margin-top: 10px; border: 0px;">
        <col span="48" style="width: 2.0833%;">
        <tr><td colspan="48">menyatakan bahwa:</td></tr>
        <?= $baris('Nama', $individu['nama'] ?? ''); ?>
        <?= $baris('NIK', get_nik($individu['nik'] ?? '')); ?>
        <?= $baris('Tempat/tanggal lahir', $tempatTanggal($individu['tempatlahir'] ?? '', $individu['tanggallahir'] ?? '')); ?>
        <?= $baris('Anak ke *)', $individu['kelahiran_anak_ke'] ?? ''); ?>
        <?= $baris('Alamat', $individu['alamat'] ?? ''); ?>
        <tr><td colspan="48">adalah anak kandung dari:</td></tr>
        <?= $baris('Nama Ibu', $input['nama_ibu'] ?? ''); ?>
        <?= $baris('NIK', $input['nik_ibu'] ?? ''); ?>
        <?= $baris('Tempat/tanggal lahir', $tempatTanggal($input['tempat_lahir_ibu'] ?? '', $input['tanggal_lahir_ibu'] ?? '')); ?>
        <?= $baris('Pekerjaan', $input['pekerjaanibu'] ?? ''); ?>
        <?= $baris('Alamat', $input['alamat_ibu'] ?? ''); ?>
    </table>

    <table class="disdukcapil" style="margin-top: 10px; border: 0px;">
        <col span="48" style="width: 2.0833%;">
        <tr><td colspan="48">yang lahir dengan penolong kelahiran:</td></tr>
        <?= $baris('Nama', $titik($input['nama_penolong'] ?? '', '......')); ?>
        <?= $baris('NIK', $titik($input['nik_penolong'] ?? '', '......')); ?>
        <?= $baris('Pekerjaan', $titik($input['pekerjaan_penolong'] ?? '', '......')); ?>
        <?= $baris('Alamat', $titik($input['alamat_penolong'] ?? '', '......')); ?>
    </table>

    <p style="margin-top: 15px; text-align: justify;">
        Demikian surat pernyataan ini saya buat dengan sebenar-benarnya dan apabila dikemudian hari ternyata
        pernyataan saya ini tidak benar, maka saya bersedia diproses secara hukum sesuai dengan peraturan
        perundang-undangan dan dokumen yang diterbitkan akibat dari pernyataan ini menjadi tidak sah.
    </p>

    <table style="margin-top: 20px; width: 100%; border: 0px;">
        <col span="48" style="width: 2.0833%;">
        <tr>
            <td colspan="24">&nbsp;</td>
            <td colspan="24" style="text-align: right;">................................................**)</td>
        </tr>
        <tr>
            <td colspan="24" style="text-align: left;">Saksi I,<br><br><br>(<?= $titik($input['nama_saksi1'] ?? ''); ?>)<br>NIK.<br><?= $titik($input['nik_saksi1'] ?? ''); ?></td>
            <td colspan="24" style="text-align: left;">Saya yang menyatakan,<br><br><br>(<?= $titik($input['nama_pelapor'] ?? ''); ?>)</td>
        </tr>
        <tr>
            <td colspan="24" style="text-align: left;">Saksi II,<br><br><br>(<?= $titik($input['nama_saksi2'] ?? ''); ?>)<br>NIK.<br><?= $titik($input['nik_saksi2'] ?? ''); ?></td>
            <td colspan="24">&nbsp;</td>
        </tr>
    </table>

    <p style="margin-top: 10px;">
        Keterangan: Lampiran ini digunakan dalam hal persyaratan berupa Surat Keterangan
        Lahir tidak terpenuhi.<br>
        *) Ditulis urutan kelahiran anak.<br>
        **) Ditulis nama Ibu Kota kabupaten/kota, tanggal-bulan-tahun.
    </p>

</page>
