<?php

namespace App\Cache;

use App\Interfaces\ICacheService;
use Closure;
use Illuminate\Support\Facades\Cache;

class CacheService implements ICacheService
{
    public function has(string $key): bool
    {
        return Cache::has($key);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return Cache::get($key, $default);
    }

    public function forget(string $key): bool
    {
        return Cache::forget($key);
    }

    public function untilNoon(string $key, Closure $callback): mixed
    {
        return Cache::remember($key, $this->secondsUntilNoon(), $callback);
    }

    private function secondsUntilNoon(): int
    {
        $now = now();
        $noon = now()->setTime(12, 0, 0);

        if ($now->greaterThanOrEqualTo($noon)) {
            $noon->addDay();
        }

        return $now->diffInSeconds($noon);
    }
}