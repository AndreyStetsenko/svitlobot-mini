<?php

namespace App\Http\Controllers;

use App\Jobs\HeartbeatJob;
use App\Services\LightService;
use Illuminate\Http\JsonResponse;

class PowerController extends Controller
{
    public function __construct(
        private LightService $lightService
    ) {}

    public function powerOn(): JsonResponse
    {
        $this->lightService->setPowerOn(true);
        HeartbeatJob::dispatch(); // запуск цепочки: job отправляет и перепланирует себя каждую минуту

        return response()->json(['status' => 'ok', 'power' => 'on']);
    }

    public function powerOff(): JsonResponse
    {
        $this->lightService->setPowerOn(false);

        return response()->json(['status' => 'ok', 'power' => 'off']);
    }

    /**
     * Проверка доступности внешнего сервиса.
     */
    public function health(): JsonResponse
    {
        $healthy = $this->lightService->checkHealth();

        return response()->json([
            'status' => $healthy ? 'ok' : 'error',
            'service_available' => $healthy,
        ], $healthy ? 200 : 503);
    }
}
