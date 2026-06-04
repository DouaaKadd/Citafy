# Citafy

Gestor de citas + recordatorios automáticos por WhatsApp para fisios, podólogos y osteópatas independientes.

**Naturaleza:** proyecto de portfolio. Métrica de éxito = construido, desplegado y demoable. No producto comercial.

## Stack

- **Backend:** Laravel 12 + PHP 8.2
- **Frontend:** Inertia.js + Vue 3 (Composition API) + TailwindCSS
- **Auth:** Laravel Breeze (Vue preset, dark mode)
- **BD:** SQLite (cero deps externas; cambiar a MySQL/Postgres es trivial vía `.env`)
- **Build:** Vite
- **Deploy objetivo:** Laravel Cloud

## Decisiones de arquitectura

### Tenancy
Cada `User` ES un tenant. Los modelos por-tenant (Patient, Service, Appointment, Reminder) tienen una FK `user_id` y se filtran por `auth()->user()->patients()` etc. en los controladores.

**Por qué:** simplicidad para MVP de portfolio. Una clínica multi-profesional requeriría una tabla `Tenant` separada y relaciones N:M con users — se documenta como next-step en el README pero no se implementa.

### WhatsApp simulado
El sistema de recordatorios persistirá los "envíos" en una tabla `reminders` con estado `pending/sent/failed`. NO se conecta a la API real de WhatsApp. La demo muestra el log de recordatorios "enviados" en el panel.

**Por qué:** WhatsApp Business API requiere verificación de negocio + número dedicado. Para portfolio el flujo y la lógica importan; la integración real se documenta como "futuro".

### Portal del paciente
Tokens firmados (`signed routes` de Laravel) en `/c/{token}` para que el paciente confirme/cancele sin login.

## Roadmap (5 semanas × 10h)

- ✅ **Semana 1** — Setup + auth (Breeze) + landing + dashboard placeholder
- **Semana 2** — CRUD pacientes + CRUD servicios
- **Semana 3** — Calendario (FullCalendar Vue) + CRUD citas con drag&drop
- **Semana 4** — Recordatorios simulados + portal del paciente + scheduler
- **Semana 5** — Pulido UI + README final + capturas + deploy + vídeo demo

## Cómo arrancar en local

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
# Dos terminales:
php artisan serve
npm run dev
```

Abrir http://localhost:8000

## Convenciones

- **Idioma:** UI en español. Código y commits en inglés (convención estándar).
- **Tests:** PHPUnit (default Laravel). Cobertura mínima: HTTP feature tests por cada CRUD.
- **Migraciones:** todas en `database/migrations/`. Una migración = un cambio atómico.
- **Modelos por-tenant:** siempre con `user_id` FK + cast en `casts()` + relación `belongsTo(User::class)`.
