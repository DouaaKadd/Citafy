<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    laravelVersion: { type: String, required: true },
    phpVersion: { type: String, required: true },
});

const features = [
    {
        title: 'Calendario sin fricciones',
        desc: 'Arrastra, suelta y mueve citas. Vista semanal y mensual pensadas para clínicas pequeñas.',
        icon: 'calendar',
    },
    {
        title: 'Recordatorios por WhatsApp',
        desc: 'Avisos automáticos 24h antes. Tus pacientes no se olvidan. Tus huecos no se pierden.',
        icon: 'whatsapp',
    },
    {
        title: 'Portal del paciente',
        desc: 'Enlace privado para que el paciente confirme o cancele sin descargar nada.',
        icon: 'link',
    },
    {
        title: 'Pensado para autónomos',
        desc: 'Sin formación, sin contratos largos. Empiezas en 5 minutos y cobras lo que vale tu tiempo.',
        icon: 'spark',
    },
];
</script>

<template>
    <Head title="Citafy — Gestor de citas para fisios" />

    <div class="min-h-screen bg-gradient-to-b from-slate-50 to-white text-slate-900 dark:from-slate-950 dark:to-slate-900 dark:text-slate-100">
        <header class="mx-auto flex max-w-6xl items-center justify-between px-6 py-6">
            <div class="flex items-center gap-2">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-teal-500 text-white shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <path d="M16 2v4M8 2v4M3 10h18" />
                    </svg>
                </div>
                <span class="text-xl font-semibold tracking-tight">Citafy</span>
            </div>

            <nav v-if="canLogin" class="flex items-center gap-3 text-sm">
                <Link
                    v-if="$page.props.auth.user"
                    :href="route('dashboard')"
                    class="rounded-md bg-teal-600 px-4 py-2 font-medium text-white shadow-sm hover:bg-teal-700"
                >
                    Ir al panel
                </Link>
                <template v-else>
                    <Link :href="route('login')" class="rounded-md px-3 py-2 font-medium text-slate-700 hover:text-teal-600 dark:text-slate-300 dark:hover:text-teal-400">
                        Iniciar sesión
                    </Link>
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="rounded-md bg-teal-600 px-4 py-2 font-medium text-white shadow-sm hover:bg-teal-700"
                    >
                        Crear cuenta
                    </Link>
                </template>
            </nav>
        </header>

        <section class="mx-auto max-w-6xl px-6 py-20 text-center sm:py-28">
            <span class="inline-flex items-center gap-2 rounded-full border border-teal-200 bg-teal-50 px-3 py-1 text-xs font-medium text-teal-700 dark:border-teal-800 dark:bg-teal-900/30 dark:text-teal-300">
                Para fisios, podólogos y osteópatas independientes
            </span>
            <h1 class="mt-6 text-4xl font-bold tracking-tight sm:text-6xl">
                Menos citas perdidas.<br />
                <span class="text-teal-600 dark:text-teal-400">Más tiempo en consulta.</span>
            </h1>
            <p class="mx-auto mt-6 max-w-2xl text-lg text-slate-600 dark:text-slate-400">
                Citafy gestiona tu agenda y envía recordatorios automáticos por WhatsApp a tus pacientes.
                Sin formación, sin enredos. Empiezas hoy.
            </p>
            <div class="mt-10 flex flex-wrap items-center justify-center gap-3">
                <Link
                    v-if="canRegister"
                    :href="route('register')"
                    class="rounded-lg bg-teal-600 px-6 py-3 text-base font-semibold text-white shadow-sm transition hover:bg-teal-700 hover:shadow-md"
                >
                    Empezar gratis
                </Link>
                <a href="#features" class="rounded-lg border border-slate-300 px-6 py-3 text-base font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                    Ver cómo funciona
                </a>
            </div>
        </section>

        <section id="features" class="mx-auto max-w-6xl px-6 py-16">
            <h2 class="text-center text-3xl font-bold tracking-tight sm:text-4xl">
                Lo justo. Lo que de verdad usas.
            </h2>
            <p class="mx-auto mt-3 max-w-2xl text-center text-slate-600 dark:text-slate-400">
                Sin paneles infinitos ni informes que nadie mira. Lo que necesita una consulta de barrio.
            </p>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div
                    v-for="f in features"
                    :key="f.title"
                    class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md dark:border-slate-800 dark:bg-slate-900"
                >
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-teal-100 text-teal-700 dark:bg-teal-900/40 dark:text-teal-300">
                        <svg v-if="f.icon === 'calendar'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                        <svg v-else-if="f.icon === 'whatsapp'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                        <svg v-else-if="f.icon === 'link'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                        <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold">{{ f.title }}</h3>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ f.desc }}</p>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-4xl px-6 py-20 text-center">
            <div class="rounded-2xl bg-teal-600 px-8 py-12 text-white shadow-lg sm:px-12">
                <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">
                    Tu próxima cita perdida puede ser la última
                </h2>
                <p class="mx-auto mt-3 max-w-xl text-teal-50">
                    Pruébalo gratis. Si en una semana no notas la diferencia, lo dejas y ya.
                </p>
                <Link
                    v-if="canRegister"
                    :href="route('register')"
                    class="mt-8 inline-block rounded-lg bg-white px-6 py-3 text-base font-semibold text-teal-700 shadow-sm transition hover:bg-teal-50"
                >
                    Crear cuenta gratis
                </Link>
            </div>
        </section>

        <footer class="border-t border-slate-200 px-6 py-8 text-center text-sm text-slate-500 dark:border-slate-800 dark:text-slate-500">
            <p>Citafy — Hecho en España. Laravel v{{ laravelVersion }} · PHP v{{ phpVersion }}</p>
        </footer>
    </div>
</template>
