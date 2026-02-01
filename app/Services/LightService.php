<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LightService
{
    private const HEARTBEAT_INTERVAL_SECONDS = 55;

    public function isPowerOn(): bool
    {
        $row = DB::table('power_state')->where('id', 1)->first();
        return $row ? (bool) $row->is_on : false;
    }

    public function setPowerOn(bool $on): void
    {
        DB::table('power_state')->where('id', 1)->update([
            'is_on' => $on,
            'updated_at' => now(),
        ]);
    }

    public function getServiceUrl(): string
    {
        return rtrim((string) config('services.light_service.url'), '/');
    }

    /**
     * Отправить heartbeat на внешний сервис.
     * Не чаще одного раза в HEARTBEAT_INTERVAL_SECONDS (защита через БД при cron + queue).
     */
    public function sendHeartbeat(): bool
    {
        $url = $this->getServiceUrl();
        if (empty($url)) {
            Log::warning('LightService: LIGHT_SERVICE_URL не задан');
            return false;
        }

        $cutoff = now()->subSeconds(self::HEARTBEAT_INTERVAL_SECONDS);
        $updated = DB::table('power_state')
            ->where('id', 1)
            ->where('is_on', true)
            ->where(function ($q) use ($cutoff) {
                $q->whereNull('last_heartbeat_at')->orWhere('last_heartbeat_at', '<', $cutoff);
            })
            ->update(['last_heartbeat_at' => now(), 'updated_at' => now()]);

        if ($updated === 0) {
            return false; // уже отправил другой процесс или свет выключен
        }

        try {
            $response = Http::timeout(5)->post($url);
            $ok = $response->successful();
            if (!$ok) {
                Log::warning('LightService: сервис вернул ' . $response->status());
            }
            return $ok;
        } catch (\Throwable $e) {
            Log::error('LightService: ошибка запроса', ['message' => $e->getMessage()]);
            // Откатываем last_heartbeat_at, чтобы повторить при следующем запуске
            DB::table('power_state')->where('id', 1)->update(['last_heartbeat_at' => null]);
            return false;
        }
    }

    /**
     * Проверить доступность сервиса через /health.
     */
    public function checkHealth(): bool
    {
        $baseUrl = $this->getServiceUrl();
        if (empty($baseUrl)) {
            return false;
        }

        $healthUrl = $baseUrl . '/health';

        try {
            $response = Http::timeout(5)->get($healthUrl);
            return $response->successful();
        } catch (\Throwable $e) {
            Log::error('LightService health check failed', ['message' => $e->getMessage()]);
            return false;
        }
    }
}
