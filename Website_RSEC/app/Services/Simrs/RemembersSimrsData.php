<?php

namespace App\Services\Simrs;

use Closure;
use Illuminate\Support\Facades\Cache;

/** Cache singkat agar halaman publik tidak membebani database rumah sakit. */
trait RemembersSimrsData
{
    protected function remember(string $key, string $ttlKey, Closure $callback): mixed
    {
        $ttl = (int) config("simrs.cache_ttl.{$ttlKey}", 0);

        return $ttl > 0
            ? Cache::store(config('simrs.cache_store'))->remember("simrs.{$key}", $ttl, $callback)
            : $callback();
    }
}
