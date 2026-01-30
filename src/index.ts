import cors from 'cors';
import express from 'express';
import { config } from './config.js';
import { createPowerRouter } from './routes/power.js';
import { createStore } from './store/index.js';
import { startHeartbeatWorker } from './worker/heartbeat.js';

const store = createStore();
const app = express();

app.use(cors());
app.use(express.json());

app.use('/power', createPowerRouter(store));

app.get('/health', (_req, res) => {
  res.json({ status: 'ok' });
});

const heartbeatTask = startHeartbeatWorker(store);

app.listen(config.port, () => {
  console.log(`Сервер запущен на порту ${config.port}`);
});

process.on('SIGTERM', () => {
  heartbeatTask?.stop();
  process.exit(0);
});
