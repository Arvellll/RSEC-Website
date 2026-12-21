{{-- Kotak bantuan di kolom samping formulir. --}}
<div class="reg-aside__block">
    <h2>Butuh bantuan?</h2>
    <p>Petugas info layanan siap membantu mengisi formulir pada jam kerja.</p>
    <div class="reg-aside__actions">
        <a href="{{ $hospital['contact']['whatsapp_href'] }}" target="_blank" rel="noopener" class="btn-rs btn-rs--whatsapp">
            <i class="bi bi-whatsapp" aria-hidden="true"></i> WhatsApp
            <span class="visually-hidden">(tab baru)</span>
        </a>
        <a href="{{ $hospital['contact']['phone_href'] }}" class="btn-rs btn-rs--line">
            <i class="bi bi-telephone" aria-hidden="true"></i> {{ $hospital['contact']['phone'] }}
        </a>
    </div>
    <p class="reg-aside__note">
        Kondisi gawat darurat? Langsung ke IGD 24 jam, tidak perlu mendaftar online.
    </p>
</div>
