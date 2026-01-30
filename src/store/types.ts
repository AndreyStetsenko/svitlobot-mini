export interface PowerState {
  isCharging: boolean;
  lastConnectedAt: Date | null;
  lastDisconnectedAt: Date | null;
}

export interface IStore {
  getPowerState(): Promise<PowerState>;
  setCharging(charging: boolean): Promise<void>;
}
