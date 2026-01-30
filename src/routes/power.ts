import { Router } from 'express';
import type { IStore } from '../store/types.js';

export function createPowerRouter(store: IStore): Router {
  const router = Router();

  router.post('/connected', async (_req, res) => {
    await store.setCharging(true);
    res.status(200).json({ ok: true, state: 'charging' });
  });

  router.post('/disconnected', async (_req, res) => {
    await store.setCharging(false);
    res.status(200).json({ ok: true, state: 'disconnected' });
  });

  router.get('/status', async (_req, res) => {
    const state = await store.getPowerState();
    res.json(state);
  });

  return router;
}
