<?php

/*
 *
 * File ini bagian dari:
 *
 * OpenSID
 *
 * Sistem informasi desa sumber terbuka untuk memajukan desa
 *
 * Aplikasi dan source code ini dirilis berdasarkan lisensi GPL V3
 *
 * Hak Cipta 2009 - 2015 Combine Resource Institution (http://lumbungkomunitas.net/)
 * Hak Cipta 2016 - 2025 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
 *
 * Dengan ini diberikan izin, secara gratis, kepada siapa pun yang mendapatkan salinan
 * dari perangkat lunak ini dan file dokumentasi terkait ("Aplikasi Ini"), untuk diperlakukan
 * tanpa batasan, termasuk hak untuk menggunakan, menyalin, mengubah dan/atau mendistribusikan,
 * asal tunduk pada syarat berikut:
 *
 * Pemberitahuan hak cipta di atas dan pemberitahuan izin ini harus disertakan dalam
 * setiap salinan atau bagian penting Aplikasi Ini. Barang siapa yang menghapus atau menghilangkan
 * pemberitahuan ini melanggar ketentuan lisensi Aplikasi Ini.
 *
 * PERANGKAT LUNAK INI DISEDIAKAN "SEBAGAIMANA ADANYA", TANPA JAMINAN APA PUN, BAIK TERSURAT MAUPUN
 * TERSIRAT. PENULIS ATAU PEMEGANG HAK CIPTA SAMA SEKALI TIDAK BERTANGGUNG JAWAB ATAS KLAIM, KERUSAKAN ATAU
 * KEWAJIBAN APAPUN ATAS PENGGUNAAN ATAU LAINNYA TERKAIT APLIKASI INI.
 *
 * @package   OpenSID
 * @author    Tim Pengembang OpenDesa
 * @copyright Hak Cipta 2009 - 2015 Combine Resource Institution (http://lumbungkomunitas.net/)
 * @copyright Hak Cipta 2016 - 2025 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
 * @license   http://www.gnu.org/licenses/gpl.html GPL V3
 * @link      https://github.com/OpenSID/OpenSID
 *
 */

use App\Models\PendudukSaja;

defined('BASEPATH') || exit('No direct script access allowed');

include STORAGEPATH.'app/template/lampiran/kode_pelapor_saksi.php';

if (! empty($input['id_pend_pelapor'])) {
    $input['tempat_lahir_pelapor'] = $pelapor['tempatlahir'] ?? '';
    // dataSurat() already appends the hamlet to the address, so it must not be appended again.
    $input['alamat_pelapor'] = $pelapor['alamat'] ?? '';
} else {
    $input['tempat_lahir_pelapor'] = $input['pelapor']['tempatlahir'] ?? '';
}

$ibu = (new PendudukSaja)->dataIbu($individu['id'], $input['id_pend_ibu'] ?? null);
if (! empty($ibu['id'])) {
    $input['nik_ibu'] = get_nik($ibu['nik']);
    $input['nama_ibu'] = $ibu['nama'];
    $input['tempat_lahir_ibu'] = $ibu['tempatlahir'];
    $input['tanggal_lahir_ibu'] = $ibu['tanggallahir'];
    $input['pekerjaanibu'] = $ibu['pek'];
    $input['alamat_ibu'] = trim($ibu['alamat'].' '.$ibu['dusun']);
} else {
    // The mother is not a registered resident, so only the name and NIK stored on the child are known.
    $input['nik_ibu'] = empty($ibu['nik']) ? '' : get_nik($ibu['nik']);
    $input['nama_ibu'] = $ibu['nama'] ?? '';
    $input['tempat_lahir_ibu'] = '';
    $input['tanggal_lahir_ibu'] = '';
    $input['pekerjaanibu'] = '';
    $input['alamat_ibu'] = '';
}

if (! empty($input['id_pend_penolong'])) {
    $penolong = (new PendudukSaja)->dataSurat($input['id_pend_penolong']);
    $input['nama_penolong'] = $penolong['nama'];
    $input['nik_penolong'] = get_nik($penolong['nik']);
    $input['pekerjaan_penolong'] = $penolong['pekerjaan'];
    $input['alamat_penolong'] = $penolong['alamat'];
} else {
    $penolong = $input['penolong'] ?? [];
    $input['nama_penolong'] = $penolong['nama'] ?? '';
    $input['nik_penolong'] = empty($penolong['nik']) ? '' : get_nik($penolong['nik']);
    $input['pekerjaan_penolong'] = $penolong['pekerjaan'] ?? '';
    $input['alamat_penolong'] = trim(($penolong['alamat_jalan'] ?? '').' '.($penolong['nama_dusun'] ?? ''));
}
