{{-- Ajakan bertindak di akhir halaman pelayanan. Butuh $hospital. --}}
@php($contact = $hospital['contact'])

<section class="section section--tight svc-cta-wrap" aria-labelledby="svc-cta-title">
    <div class="container">
        <div class="svc-cta">
            <div class="svc-cta__text">
                <h2 id="svc-cta-title">Butuh bantuan memilih layanan?</h2>
                <p>Petugas info layanan siap membantu Anda pada jam kerja. Untuk kondisi gawat darurat, IGD kami buka 24 jam setiap hari.</p>
            </div>
            <div class="svc-cta__actions">
                <a href="{{ $hospital['external']['registration']['url'] }}" target="_blank" rel="noopener" class="btn-rs btn-rs--ehealth">
                    <img src="{{ asset('images/partners/logo-pemkot-surabaya.png') }}" class="btn-rs__logo" width="125" height="158" alt="">
                    Daftar Online
                    <span class="visually-hidden">(tab baru)</span>
                </a>
                <a href="{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener" class="btn-rs btn-rs--whatsapp">
                    <i class="bi bi-whatsapp" aria-hidden="true"></i>
                    WhatsApp Info Layanan
                    <span class="visually-hidden">(tab baru)</span>
                </a>
            </div>
        </div>
    </div>
</section>
