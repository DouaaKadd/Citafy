# Plan de post de LinkedIn — Lanzamiento de Citafy

Objetivo: **visibilidad para reclutadores y ofertas**. Tono: **técnico-profesional**.
Fecha objetivo de publicación: **final semana 5** (cuando esté deployed + vídeo demo listo).

---

## Materiales a capturar AHORA (no esperar a semana 5)

Empieza ya, durante las semanas 2-4, porque luego no recuerdas detalles:

- [ ] **Capturas (mínimo 4):**
  - [ ] Landing pública (`/`) con dark mode
  - [ ] Dashboard con datos reales (al menos 5 pacientes, 3 servicios cargados)
  - [ ] Calendario con citas (semana 3 → captura en cuanto esté)
  - [ ] Portal del paciente (semana 4)
- [ ] **Vídeo demo (60-90 segundos máximo):**
  - Login → crear paciente → crear servicio → crear cita → ver recordatorio simulado → portal del paciente confirmando.
  - Grabar con OBS o ScreenToGif. Sin audio, con subtítulos en español.
  - El vídeo es el material **más importante** para reach en LinkedIn. Sin vídeo, el post pierde >50% de alcance.
- [ ] **URL de deploy** funcional (Laravel Cloud), con credenciales demo (`demo@citafy.test` / `demo1234`).
- [ ] **Repo en GitHub público** con README completo (capturas + stack + cómo correrlo).
- [ ] **Métricas concretas para el post:**
  - Líneas de código (corre `cloc .` o `tokei` antes de publicar)
  - Número de migraciones / modelos / controllers / componentes Vue
  - Horas reales invertidas (lleva un log: semana X = N horas)

---

## Plantilla del post (rellenar en semana 5)

> 5 semanas y 50 horas para construir un SaaS de portfolio en Laravel.
>
> Acabo de terminar **Citafy** — un gestor de citas con recordatorios automáticos por WhatsApp para fisios, podólogos y osteópatas independientes. Side project para sumar a mi portfolio.
>
> Lo que entrega:
> - Calendario con drag & drop (FullCalendar + Vue 3)
> - CRUD completo de pacientes y servicios
> - Sistema de recordatorios programados (simulados — la integración real con WhatsApp Business API queda como next step)
> - Portal público para que el paciente confirme/cancele su cita sin login (signed URLs)
> - Multi-tenancy por usuario con `resolveRouteBinding` scoped — limpio, sin paquetes extra
> - Dark mode, locale español, responsive
>
> Stack:
> Laravel 12 · Inertia.js · Vue 3 (Composition API) · TailwindCSS · SQLite · Vite · Laravel Cloud
>
> Decisiones técnicas que tomé (y por qué):
>
> **SQLite en vez de MySQL** — Para portfolio el coste de tener una BD externa no compensa. Cambiar a Postgres en producción es media hora (un cambio en .env y migrate:fresh).
>
> **Inertia + Vue en vez de API REST + SPA separados** — Menos código duplicado, menos boilerplate de auth, una sola codebase. La curva es la justa si vienes de Laravel tradicional.
>
> **Multi-tenancy minimalista** — Cada `User` es su propio tenant. `resolveRouteBinding` filtra por `user_id` en el modelo, así nunca puedes acceder a recursos de otro tenant aunque manipules la URL. Cero paquetes, ~5 líneas por modelo.
>
> Números reales:
> - [LÍNEAS_CÓDIGO] líneas (PHP + Vue)
> - [N_MIGRACIONES] migraciones, [N_MODELOS] modelos, [N_CONTROLLERS] controllers, [N_VUE] componentes Vue
> - [HORAS] horas a lo largo de 5 semanas, en ratos sueltos
>
> Demo en vivo (datos de prueba): [URL_DEPLOY]
> Código: [URL_REPO]
>
> Si trabajas en una empresa con stack Laravel/Vue y buscáis desarrolladores con experiencia entregando producto end-to-end, mi DM está abierto.
>
> #Laravel #VueJS #InertiaJS #DesarrolloWeb #SaaS #Portfolio

---

## Decisiones tácticas de formato

- **Longitud:** 200-350 palabras. La plantilla está sobre 280, en el rango óptimo para LinkedIn.
- **Hook (línea 1):** "5 semanas y 50 horas para construir un SaaS de portfolio en Laravel." Tiene número + verbo + concreción → corte ideal antes del "ver más".
- **Emojis:** cero, salvo que añadas 1-2 muy puntuales (📅 al lado del calendario, por ejemplo). En tech español el exceso de emojis baja la percepción de seriedad.
- **Hashtags:** 4-5 al final, no en mitad del texto.
- **Imagen/vídeo:** SUBE EL VÍDEO. Si solo subes capturas, usa máximo 4 en formato carrusel (PDF montado o LinkedIn nativo).
- **Hora de publicación:** martes o miércoles, 9:00-10:00 hora España. Es cuando hay más reclutadores y devs activos.
- **CTA:** el del final ("DM abierto") funciona si estás buscando ofertas. Si no, cambiar por "feedback bienvenido en comentarios".

---

## Variantes / posts complementarios (semanas 6+)

Si quieres convertirlo en una mini-serie tras el lanzamiento:

1. **Post técnico standalone:** "Multi-tenancy en Laravel sin paquetes: 5 líneas y `resolveRouteBinding`" — más técnico, atrae devs.
2. **Post de retrospectiva:** "Lo que aprendí construyendo 5 horas/semana durante 5 semanas" — más personal.
3. **Post de decisión:** "Por qué elegí Inertia.js en vez de Laravel + SPA separado" — debate, mucho engagement.

Cada uno se publica con 1-2 semanas de separación para mantener feed activo sin saturar.
