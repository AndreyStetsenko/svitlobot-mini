import { config } from '../config.js';
import { MemoryStore } from './memory-store.js';
import type { IStore } from './types.js';

export type { IStore, PowerState } from './types.js';

export function createStore(): IStore {
  if (config.storage === 'memory') {
    return new MemoryStore();
  }
  // Для Redis: return new RedisStore();
  return new MemoryStore();
}
