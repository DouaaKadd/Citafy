<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    reminders: Object,
    pendingCount: Number,
});

const processing = ref(false);

const dispatchAll = () => {
    if (processing.value) return;
    processing.value = true;
    router.post(route('reminders.dispatch-all'), {}, {
        preserveScroll: true,
        onFinish: () => { processing.value = false; },
    });
};

const statusBadge = (status) => ({
    pending: 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-200',
    sent: 'bg-teal-100 text-teal-800 dark:bg-teal-900/30 dark:text-teal-200',
    cancelled: 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
    failed: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-200',
}[status] ?? 'bg-gray-100 text-gray-700');

const statusLabel = (status) => ({
    pending: 'Pendiente',
    sent: 'Enviado',
    cancelled: 'Cancelado',
    failed: 'Fallido',
}[status] ?? status);

const formatDateTime = (datetime) => {
    if (!datetime) return '—';
    return new Intl.DateTimeFormat('es-ES', {
        day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit',
    }).format(new Date(datetime));
};
</script>

<template>
    <Head title="Recordatorios" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Recordatorios
                </h2>
                <button
                    @click="dispatchAll"
                    :disabled="processing || pendingCount === 0"
                    class="rounded-md bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-700 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    {{ processing ? 'Procesando...' : `Procesar ${pendingCount} pendientes ahora` }}
                </button>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-4 sm:px-6 lg:px-8">
                <div class="rounded-md border border-slate-200 bg-white p-4 text-sm text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                    <p>
                        Los recordatorios se programan automáticamente 24h antes de cada cita.
                        Para el portfolio están <span class="font-semibold">simulados</span>: no se envían realmente por WhatsApp, pero el flujo (programación, envío, payload del mensaje y estado) es funcional y persiste en BD.
                    </p>
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Estado</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Paciente</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Servicio</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Programado</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Enviado</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Canal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            <tr v-if="reminders.data.length === 0">
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                    Aún no hay recordatorios. Crea una <Link :href="route('appointments.index')" class="text-teal-600 hover:underline">cita</Link> y se programará uno automáticamente.
                                </td>
                            </tr>
                            <tr v-for="reminder in reminders.data" :key="reminder.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="whitespace-nowrap px-4 py-3 text-sm">
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold" :class="statusBadge(reminder.status)">
                                        {{ statusLabel(reminder.status) }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                    <span v-if="reminder.appointment">
                                        {{ reminder.appointment.patient.first_name }} {{ reminder.appointment.patient.last_name }}
                                    </span>
                                    <span v-else class="italic text-gray-400">Cita eliminada</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                    <span v-if="reminder.appointment" class="inline-flex items-center gap-2">
                                        <span class="h-2 w-2 rounded-full" :style="{ backgroundColor: reminder.appointment.service.color }"></span>
                                        {{ reminder.appointment.service.name }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ formatDateTime(reminder.scheduled_for) }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ formatDateTime(reminder.sent_at) }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600 dark:text-gray-400 capitalize">{{ reminder.channel }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="reminders.last_page > 1" class="flex items-center justify-between rounded-lg bg-white px-4 py-3 shadow-sm dark:bg-gray-800">
                    <div class="text-sm text-gray-600 dark:text-gray-400">
                        Página {{ reminders.current_page }} de {{ reminders.last_page }}
                    </div>
                    <div class="space-x-1">
                        <Link
                            v-for="link in reminders.links"
                            :key="link.label"
                            :href="link.url ?? '#'"
                            v-html="link.label"
                            :class="[
                                'inline-block rounded-md px-3 py-1 text-sm',
                                link.active ? 'bg-teal-600 text-white' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700',
                                !link.url ? 'opacity-50 pointer-events-none' : '',
                            ]"
                            preserve-scroll
                        />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
