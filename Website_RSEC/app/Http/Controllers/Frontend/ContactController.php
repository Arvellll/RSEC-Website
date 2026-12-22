<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/** Halaman Kontak: kanal resmi, lokasi & peta, jam layanan. Data dari config/hospital.php. */
class ContactController extends Controller
{
    public function __invoke(): View
    {
        $hospital = config('hospital');
        $contact = $hospital['contact'];
        $mapsQuery = urlencode($contact['maps_query']);

        $channels = [
            [
                'label' => 'Telepon & IGD 24 jam', 'icon' => 'telephone', 'tone' => 'danger',
                'value' => $contact['phone'], 'href' => $contact['phone_href'],
                'note' => 'Informasi umum dan panggilan ambulans.', 'action' => 'Telepon sekarang',
            ],
            [
                'label' => 'WhatsApp info layanan', 'icon' => 'whatsapp', 'tone' => 'wa',
                'value' => $contact['whatsapp'], 'href' => $contact['whatsapp_href'], 'external' => true,
                'note' => 'Jadwal dokter, kamar, dan layanan pada jam kerja.', 'action' => 'Chat WhatsApp',
            ],
            [
                'label' => 'Email', 'icon' => 'envelope', 'tone' => 'rose',
                'value' => $contact['email'], 'href' => 'mailto:'.$contact['email'],
                'note' => 'Surat resmi, kerja sama, dan permohonan data.', 'action' => 'Kirim email',
            ],
            ...collect($hospital['social'])->map(fn (array $s) => [
                'label' => $s['label'], 'icon' => $s['icon'], 'tone' => 'rose',
                'value' => '@'.basename(rtrim($s['url'], '/')), 'href' => $s['url'], 'external' => true,
                'note' => 'Kabar terbaru, edukasi kesehatan, dan kegiatan.', 'action' => 'Kunjungi',
            ])->all(),
        ];

        return view('pages.kontak.index', [
            'hospital' => $hospital,
            'contact' => $contact,
            'channels' => $channels,
            'mapsUrl' => "https://www.google.com/maps/search/?api=1&query={$mapsQuery}",
            'shortcuts' => [
                ['title' => 'Pendaftaran online', 'text' => 'Daftar lewat eHealth Surabaya', 'icon' => 'phone', 'url' => $hospital['external']['registration']['url'], 'external' => true],
                ['title' => 'Jadwal dokter', 'text' => 'Cek dokter yang praktik hari ini', 'icon' => 'calendar2-week', 'url' => route('informasi.jadwal-dokter')],
                ['title' => 'Pengaduan', 'text' => 'Sampaikan keluhan & saran', 'icon' => 'megaphone', 'url' => route('informasi.pengaduan')],
                ['title' => 'Tanya jawab', 'text' => 'Jawaban pertanyaan umum', 'icon' => 'question-circle', 'url' => route('informasi.faq')],
            ],
        ]);
    }
}
