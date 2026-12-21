<?php

namespace App\Services\Simrs\Database;

use App\Contracts\Simrs\RoomAvailabilityRepository;
use Carbon\CarbonInterface;

class DatabaseRoomAvailabilityRepository extends SimrsRepository implements RoomAvailabilityRepository
{
    public function rooms(): array
    {
        // TODO(backend): jumlah tempat tidur per ruangan.
        // Bila RS sudah mengirim data ke SIRANAP, sumbernya biasanya sama.
        //
        // return $this->db()->table('kamar as k')
        //     ->join('bangsal as b', 'b.kd_bangsal', '=', 'k.kd_bangsal')
        //     ->where('k.statusdata', '1')
        //     ->groupBy('b.kd_bangsal', 'b.nm_bangsal', 'k.kelas')
        //     ->selectRaw("b.kd_bangsal as code, b.nm_bangsal as name, k.kelas,
        //                  COUNT(*) as total, SUM(k.status = 'ISI') as occupied")
        //     ->get()
        //     ->map(fn ($r) => [
        //         'code' => $r->code,
        //         'name' => $r->name,
        //         'class' => $this->mapClass($r->kelas),   // vip|kelas-1|kelas-2|kelas-3|intensif|isolasi
        //         'unit' => 'Dewasa',
        //         'total' => (int) $r->total,
        //         'occupied' => (int) $r->occupied,
        //         'gender' => 'campur',
        //     ])->all();

        $this->notImplemented(__FUNCTION__);
    }

    public function updatedAt(): CarbonInterface
    {
        $this->notImplemented(__FUNCTION__);
    }
}
