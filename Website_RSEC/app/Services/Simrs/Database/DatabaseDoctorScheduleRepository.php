<?php

namespace App\Services\Simrs\Database;

use App\Contracts\Simrs\DoctorScheduleRepository;
use Carbon\CarbonInterface;

class DatabaseDoctorScheduleRepository extends SimrsRepository implements DoctorScheduleRepository
{
    public function clinics(): array
    {
        // TODO(backend): ambil poli/klinik + dokter + jadwal praktik.
        // Kembalikan bentuk yang dijelaskan di DoctorScheduleRepository.
        // Contoh (nama tabel menyesuaikan SIMRS):
        //
        // $rows = $this->db()->table('jadwal_dokter as j')
        //     ->join('poliklinik as p', 'p.kd_poli', '=', 'j.kd_poli')
        //     ->join('dokter as d', 'd.kd_dokter', '=', 'j.kd_dokter')
        //     ->where('d.status', 1)
        //     ->get(['p.kd_poli', 'p.nm_poli', 'd.nm_dokter', 'j.hari_kerja', 'j.jam_mulai', 'j.jam_selesai']);
        //
        // Lalu kelompokkan per klinik: slug, name, specialty, icon, floor,
        // doctors[], sessions[] (days ISO 1-7, start "HH:MM", end, type pagi/sore).
        // Ikon & lantai tidak ada di SIMRS: petakan dari config/doctor_schedule.php
        // berdasarkan slug agar tampilan tetap sama.

        $this->notImplemented(__FUNCTION__);
    }

    public function updatedAt(): CarbonInterface
    {
        // TODO(backend): waktu perubahan jadwal terakhir, mis. MAX(updated_at).
        $this->notImplemented(__FUNCTION__);
    }
}
