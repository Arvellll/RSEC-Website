<?php

namespace App\Services\Simrs\Database;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Facades\DB;
use LogicException;

/**
 * Dasar semua implementasi yang membaca database SIMRS.
 *
 * Koneksi `simrs` didefinisikan di config/database.php (variabel SIMRS_DB_*).
 * Pakai akun database read-only: website publik tidak boleh bisa menulis
 * ke database rumah sakit, kecuali lewat RegistrationGateway.
 */
abstract class SimrsRepository
{
    protected function db(): ConnectionInterface
    {
        return DB::connection(config('simrs.connection'));
    }

    protected function notImplemented(string $method): never
    {
        throw new LogicException(
            static::class."::{$method}() belum diimplementasikan. ".
            'Isi query-nya atau set driver ke "demo" di .env (lihat docs/integrasi-simrs.md).'
        );
    }
}
