<?php

namespace App\Interfaces;

use Closure;

interface ICacheService
{
    public function has(string $key): bool;
    public function get(string $key, mixed $default = null): mixed;
    public function forget(string $key): bool;
    public function untilNoon(string $key, Closure $callback): mixed;
}