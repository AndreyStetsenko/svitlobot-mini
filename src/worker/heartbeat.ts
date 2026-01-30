import axios from 'axios';
import cron from 'node-cron';
import { config } from '../config.js';
import type { IStore } from '../store/types.js';

export function startHeartbeatWorker(store: IStore): cron.ScheduledTask | null {
  if (!config.heartbeatUrl) {
    console.warn('[heartbeat] HEARTBEAT_URL не задан — worker не запущен');
    return null;
  }

  const task = cron.schedule(config.heartbeatCron, async () => {
    const state = await store.getPowerState();
    if (!state.isCharging) return;

    try {
      await axios.post(config.heartbeatUrl, {
        source: 'checksvet',
        charging: true,
        lastConnectedAt: state.lastConnectedAt?.toISOString(),
        timestamp: new Date().toISOString(),
      }, { timeout: 10000 });
    } catch (err) {
      console.error('[heartbeat] Ошибка отправки:', err instanceof Error ? err.message : err);
    }
  });

  console.log('[heartbeat] Worker запущен, cron:', config.heartbeatCron);
  return task;
}
