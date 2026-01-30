<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LightService
{
    private const CACHE_KEY = 'light_power_on';
    private const CACHE_TTL = 86400; // 24 hours

    public function isPowerOn(): bool
    {
        return (bool) Cache::get(self::CACHE_KEY, false);
    }

    public function setPowerOn(bool $on): void
    {
        Cache::put(self::CACHE_KEY, $on, self::CACHE_TTL);
    }

    public function getServiceUrl(): string
    {
        return rtrim(config('services.light_service.url'), '/');
    }

    /**
     * Отправить heartbeat на внешний сервис.
     */
    public function sendHeartbeat(): bool
    {
        $url = $this->getServiceUrl();
        if (empty($url)) {
            Log::warning('LightService: LIGHT_SERVICE_URL не задан');
            return false;
        }

        try {
            $response = Http::timeout(5)->post($url);
            if (!$response->successful()) {
                Log::warning('LightService: сервис вернул ' . $response->status());
                return false;
            }
            return true;
        } catch (\Throwable $e) {
            Log::error('LightService: ошибка запроса', ['message' => $e->getMessage()]);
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
