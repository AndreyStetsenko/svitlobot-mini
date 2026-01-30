# checksvet

Микросервис мониторинга электропитания: принимает сигналы от iPhone о зарядке, хранит состояние, при наличии питания шлёт heartbeat на внешний сервер.

## Запуск

```bash
cp .env.example .env
# Заполни HEARTBEAT_URL
npm install
npm run dev   # разработка
npm run build && npm start  # production
```

## API

- `POST /power/connected` — зарядка подключена
- `POST /power/disconnected` — зарядка отключена
- `GET /power/status` — текущее состояние
- `GET /health` — проверка живости сервиса

## Конфиг (.env)

| Переменная | Описание |
|------------|----------|
| PORT | Порт сервера (по умолчанию 3000) |
| HEARTBEAT_URL | URL для отправки heartbeat (обязательно для worker) |
| HEARTBEAT_CRON | Расписание cron (по умолчанию каждую минуту) |
| STORAGE | `memory` (по умолчанию), позже — redis |

Heartbeat отправляется только когда `isCharging === true`. Тело запроса: `{ source, charging, lastConnectedAt, timestamp }`.
