import type { IStore, PowerState } from './types.js';

const initialState: PowerState = {
  isCharging: false,
  lastConnectedAt: null,
  lastDisconnectedAt: null,
};

export class MemoryStore implements IStore {
  private state: PowerState = { ...initialState };

  async getPowerState(): Promise<PowerState> {
    return { ...this.state };
  }

  async setCharging(charging: boolean): Promise<void> {
    const now = new Date();
    if (charging) {
      this.state = {
        isCharging: true,
        lastConnectedAt: now,
        lastDisconnectedAt: this.state.lastDisconnectedAt,
      };
    } else {
      this.state = {
        isCharging: false,
        lastConnectedAt: this.state.lastConnectedAt,
        lastDisconnectedAt: now,
      };
    }
  }
}
