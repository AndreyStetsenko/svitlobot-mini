import 'dotenv/config';

export const config = {
  port: parseInt(process.env.PORT ?? '3000', 10),
  heartbeatUrl: process.env.HEARTBEAT_URL ?? '',
  heartbeatCron: process.env.HEARTBEAT_CRON ?? '*/1 * * * *',
  storage: process.env.STORAGE ?? 'memory',
} as const;
