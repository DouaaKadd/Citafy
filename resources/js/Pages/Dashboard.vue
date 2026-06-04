<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: Object,
});
</script>

<template>
    <Head title="Panel" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Panel
            </h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-lg bg-gradient-to-r from-teal-600 to-teal-500 p-8 text-white shadow-sm">
                    <h3 class="text-2xl font-bold">Hola, {{ $page.props.auth.user.name }}</h3>
                    <p class="mt-2 max-w-2xl text-teal-50">
                        <span v-if="stats.appointments_today > 0">
                            Tienes {{ stats.appointments_today }} {{ stats.appointments_today === 1 ? 'cita hoy' : 'citas hoy' }}.
                        </span>
                        <span v-else>
                            Hoy no tienes citas en agenda.
                        </span>
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <Link
                        :href="route('patients.index')"
                        class="block rounded-lg bg-white p-6 shadow-sm transition hover:shadow-md dark:bg-gray-800"
                    >
                        <div class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ stats.patients }}</div>
                        <div class="mt-1 text-sm text-gray-600 dark:text-gray-400">Pacientes</div>
                    </Link>

                    <Link
                        :href="route('appointments.index')"
                        class="block rounded-lg bg-white p-6 shadow-sm transition hover:shadow-md dark:bg-gray-800"
                    >
                        <div class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ stats.appointments_this_week }}</div>
                        <div class="mt-1 text-sm text-gray-600 dark:text-gray-400">Citas esta semana</div>
                    </Link>

                    <Link
                        :href="route('services.index')"
                        class="block rounded-lg bg-white p-6 shadow-sm transition hover:shadow-md dark:bg-gray-800"
                    >
                        <div class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ stats.services_active }}</div>
                        <div class="mt-1 text-sm text-gray-600 dark:text-gray-400">Servicios activos</div>
                    </Link>

                    <Link
                        :href="route('reminders.index')"
                        class="block rounded-lg bg-white p-6 shadow-sm transition hover:shadow-md dark:bg-gray-800"
                    >
                        <div class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ stats.reminders_sent }}</div>
                        <div class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            Recordatorios enviados
                            <span v-if="stats.reminders_pending > 0" class="ml-1 inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-xs text-amber-800 dark:bg-amber-900/40 dark:text-amber-200">
                                {{ stats.reminders_pending }} pendientes
                            </span>
                        </div>
                    </Link>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                    <h4 class="text-base font-semibold text-gray-900 dark:text-gray-100">Atajos rápidos</h4>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <Link :href="route('appointments.index')" class="rounded-md bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">
                            Abrir calendario
                        </Link>
                        <Link :href="route('patients.create')" class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-600 dark:hover:bg-gray-700">
                            + Paciente
                        </Link>
                        <Link :href="route('services.create')" class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-600 dark:hover:bg-gray-700">
                            + Servicio
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
