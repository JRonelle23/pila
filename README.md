# QueueDesk (Laravel + Vue)

A lightweight web-based queueing and ticket-calling system built with a Laravel API backend and a Vue 3 frontend.

## Features
- Issue queue tickets by service type (`general`, `priority`, `billing`)
- Live status board (Vue 3) with polling refresh
- Staff counter view to call next ticket and mark completed
- Basic wait-time calculation *(partial)*
- WebSocket / sound announcement on call *(planned)*

## Quick Start
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

In a second terminal:
```bash
npm install
npm run dev
```

## Project Layout
```
app/
  Http/Controllers/QueueController.php
  Models/Ticket.php
  Services/QueueService.php
  Support/TicketFormatter.php
database/migrations/
  2026_01_01_000001_create_tickets_table.php
routes/
  api.php
resources/js/
  app.js
  components/
    LiveBoard.vue
    CounterPanel.vue
tests/Feature/
  QueueApiTest.php
```

## Notes
- TODO: Document queue reset schedule and `.env` settings (`QUEUEDESK_PREFIX_STYLE`).
- TODO: Add Sanctum authentication for counter staff endpoints.
