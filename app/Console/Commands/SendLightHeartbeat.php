<?php

namespace App\Console\Commands;

use App\Services\LightService;
use Illuminate\Console\Command;

class SendLightHeartbeat extends Command
{
    protected $signature = 'light:heartbeat';

    protected $description = 'Отправляет heartbeat на внешний сервис, если свет включён';

    public function __construct(
        private LightService $lightService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        if (!$this->lightService->isPowerOn()) {
            return self::SUCCESS;
        }

        $this->lightService->sendHeartbeat(); // блокировка внутри не даст дублировать при работе очереди
        return self::SUCCESS;
    }
}
