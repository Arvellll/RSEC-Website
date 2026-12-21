<?php

namespace App\Services\Simrs\Database;

use App\Contracts\Simrs\SurgeryScheduleRepository;
use Carbon\CarbonInterface;

class DatabaseSurgeryScheduleRepository extends SimrsRepository implements SurgeryScheduleRepository
{
    public function forDate(CarbonInterface $date): array
    {
        // TODO(backend): jadwal operasi elektif pada $date.
        // PENTING: jangan select nama pasien, No. RM, NIK, atau diagnosis.
        //
        // return $this->db()->table('booking_operasi as b')
        //     ->join('dokter as d', 'd.kd_dokter', '=', 'b.kd_dokter')
        //     ->join('paket_operasi as o', 'o.kode_paket', '=', 'b.kode_paket')
        //     ->whereDate('b.tanggal', $date->toDateString())
        //     ->orderBy('b.jam_mulai')
        //     ->get()
        //     ->map(fn ($r) => [
        //         'id' => (string) $r->no_booking,
        //         'start' => substr($r->jam_mulai, 0, 5),
        //         'end' => $r->jam_selesai ? substr($r->jam_selesai, 0, 5) : null,
        //         'room' => $r->ruang_ok,
        //         'specialty' => $r->spesialisasi,
        //         'procedure' => $r->nm_perawatan,
        //         'surgeon' => $r->nm_dokter,
        //         'status' => $this->mapStatus($r->status),
        //     ])->all();

        $this->notImplemented(__FUNCTION__);
    }

    public function updatedAt(): CarbonInterface
    {
        $this->notImplemented(__FUNCTION__);
    }
}
