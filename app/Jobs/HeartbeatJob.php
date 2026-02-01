<?php

namespace App\Jobs;

use App\Services\LightService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class HeartbeatJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 10;

    public function handle(LightService $lightService): void
    {
        if (!$lightService->isPowerOn()) {
            return;
        }

        $lightService->sendHeartbeat();

        self::dispatch()->delay(now()->addSeconds(60));
    }
}
