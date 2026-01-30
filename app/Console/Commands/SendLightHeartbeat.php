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
            $this->comment('Свет выключен, heartbeat не отправляется.');
            return self::SUCCESS;
        }

        if ($this->lightService->sendHeartbeat()) {
            $this->info('Heartbeat отправлен.');
            return self::SUCCESS;
        }

        $this->warn('Не удалось отправить heartbeat.');
        return self::FAILURE;
    }
}
