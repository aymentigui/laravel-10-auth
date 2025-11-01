<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Carbon;

class ProgressiveThrottle
{
    // paliers en secondes: 5m, 15m, 1h, 1j
    private array $penalties = [300, 900, 3600, 86400];
    private int $window = 900; // 15min d'observation

    // $key exemple: "verify:email@example.com" ou "reset:email@example.com"
    public function canAttempt(string $key): bool
    {
        $blockUntil = Cache::get($key.':blocked_until');
        if ($blockUntil && now()->lt(Carbon::createFromTimestamp($blockUntil))) {
            return false;
        }
        return true;
    }

    public function hit(string $key): void
    {
        $counterKey = $key.':count';
        $count = Cache::add($counterKey, 0, $this->window) ? 0 : Cache::get($counterKey,0);
        $count++;
        Cache::put($counterKey, $count, $this->window);

        if ($count >= 2) { // à partir de la 2e tentative dans 15min, on pénalise
            $penaltyIndex = min($count-2, count($this->penalties)-1);
            $seconds = $this->penalties[$penaltyIndex];
            Cache::put($key.':blocked_until', now()->addSeconds($seconds)->timestamp, $seconds);
        }
    }

    public function remaining(string $key): int
    {
        $ts = Cache::get($key.':blocked_until');
        return $ts ? max(0, $ts - now()->timestamp) : 0;
    }

    public function reset(string $key): void
    {
        Cache::forget($key.':blocked_until');
        Cache::forget($key.':count');
    }
}
