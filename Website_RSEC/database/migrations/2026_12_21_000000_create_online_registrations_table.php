<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pendaftaran dari website: janji temu dokter, MCU, dan hemodialisa.
 * Disimpan di database website (bukan SIMRS) lalu diteruskan lewat
 * App\Contracts\Simrs\RegistrationGateway.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('online_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();               // kode untuk pasien, mis. JT-261221-7KQ2
            $table->string('type', 20)->index();                // janji-temu | mcu | hemodialisa
            $table->string('status', 20)->default('baru')->index(); // baru | diteruskan | dikonfirmasi | dibatalkan | gagal

            // Data pasien. NIK terenkripsi (cast `encrypted` di model).
            $table->string('patient_name');
            $table->text('nik');
            $table->date('birth_date');
            $table->string('gender', 1);                        // L | P
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->string('medical_record_no', 20)->nullable();
            $table->string('guarantor', 20);                    // umum | bpjs | asuransi | instansi

            // Kunjungan
            $table->date('visit_date')->index();
            $table->string('visit_time', 5)->nullable();        // "HH:MM" (janji temu)
            $table->string('clinic_slug')->nullable();
            $table->string('doctor_id')->nullable();
            $table->string('doctor_name')->nullable();
            $table->json('details')->nullable();                // isian khusus per jenis (paket MCU, jadwal HD, keluhan)

            // Hasil penerusan ke SIMRS
            $table->string('external_ref')->nullable();         // nomor booking dari SIMRS
            $table->text('last_error')->nullable();

            $table->timestamp('consented_at');                  // persetujuan pengolahan data
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('online_registrations');
    }
};
