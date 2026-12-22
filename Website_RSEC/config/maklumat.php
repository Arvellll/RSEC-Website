<?php

/*
|--------------------------------------------------------------------------
| Maklumat pelayanan
|--------------------------------------------------------------------------
|
| Sumber: gambar maklumat di beranda website lama
| https://rsudekacandrarini.surabaya.go.id/assets/fo/img/maklumat.jpg
| (dibaca 22-12-2026). Janji disalin apa adanya dari gambar tersebut.
|
| VERIFY: pastikan nama & gelar direktur masih yang menjabat. Bila maklumat
| diperbarui, ganti teks di sini dan `document` ke berkas resminya.
|
*/

return [

    'pledges' => [
        'Kami berjanji dan sanggup untuk melaksanakan pelayanan sesuai dengan standar pelayanan.',
        'Kami berjanji dan sanggup untuk memberikan pelayanan sesuai dengan kewajiban dan akan melakukan perbaikan secara terus menerus.',
        'Kami bersedia untuk menerima sanksi, dan/atau memberikan kompensasi apabila pelayanan yang diberikan tidak sesuai dengan standar.',
    ],

    'signatory' => [
        'position' => 'Direktur RSUD Eka Candrarini',
        'name' => 'drg. Bisukma Kurniawati, M.Kes',
    ],

    // Gambar maklumat bertanda tangan (masih disajikan website lama)
    'document' => 'https://rsudekacandrarini.surabaya.go.id/assets/fo/img/maklumat.jpg',

    // Nilai dasar ASN "BerAKHLAK" yang tercantum pada maklumat
    'values' => [
        ['letter' => 'B', 'name' => 'Berorientasi Pelayanan', 'icon' => 'heart'],
        ['letter' => 'A', 'name' => 'Akuntabel', 'icon' => 'clipboard-check'],
        ['letter' => 'K', 'name' => 'Kompeten', 'icon' => 'mortarboard'],
        ['letter' => 'H', 'name' => 'Harmonis', 'icon' => 'people'],
        ['letter' => 'L', 'name' => 'Loyal', 'icon' => 'shield-check'],
        ['letter' => 'A', 'name' => 'Adaptif', 'icon' => 'arrow-repeat'],
        ['letter' => 'K', 'name' => 'Kolaboratif', 'icon' => 'diagram-3'],
    ],

];
