<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    appointment: Object,
});

const page = usePage();
const dismissed = ref(false);
const flashSuccess = computed(() => page.props.flash?.success);
const flashError = computed(() => page.props.flash?.error);

const statusLabels = {
    scheduled: 'Programada',
    confirmed: 'Confirmada',
    cancelled: 'Cancelada',
    completed: 'Realizada',
};

const statusBadge = computed(() => {
    const map = {
        scheduled: 'bg-amber-100 text-amber-800',
        confirmed: 'bg-teal-100 text-teal-800',
        cancelled: 'bg-gray-200 text-gray-700',
        completed: 'bg-blue-100 text-blue-800',
    };
    return map[props.appointment.status] ?? map.scheduled;
});

const startsAt = computed(() => new Date(props.appointment.starts_at));
const formattedDate = computed(() => {
    const formatter = new Intl.DateTimeFormat('es-ES', {
        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
    });
    return formatter.format(startsAt.value);
});
const formattedTime = computed(() => {
    const formatter = new Intl.DateTimeFormat('es-ES', { hour: '2-digit', minute: '2-digit' });
    return formatter.format(startsAt.value);
});

const confirm = () => {
    if (processing.value) return;
    processing.value = true;
    router.post(route('public.appointments.confirm', props.appointment.public_token), {}, {
        preserveScroll: true,
        onFinish: () => { processing.value = false; },
    });
};

const cancel = () => {
    if (processing.value) return;
    if (!window.confirm('¿Seguro que quieres cancelar esta cita?')) return;
    processing.value = true;
    router.post(route('public.appointments.cancel', props.appointment.public_token), {}, {
        preserveScroll: true,
        onFinish: () => { processing.value = false; },
    });
};

const processing = ref(false);
const canConfirm = computed(() => props.appointment.status === 'scheduled');
const canCancel = computed(() => ['scheduled', 'confirmed'].includes(props.appointment.status));
</script>

<template>
    <Head title="Tu cita" />

    <div class="min-h-screen bg-gradient-to-b from-slate-50 to-white text-slate-900 dark:from-slate-950 dark:to-slate-900 dark:text-slate-100">
        <header class="mx-auto flex max-w-2xl items-center px-6 py-6">
            <Link href="/" class="flex items-center gap-2">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-teal-500 text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <path d="M16 2v4M8 2v4M3 10h18" />
                    </svg>
                </div>
                <span class="text-lg font-semibold">Citafy</span>
            </Link>
        </header>

        <main class="mx-auto max-w-2xl px-6 py-8">
            <div v-if="(flashSuccess || flashError) && !dismissed" class="mb-4 flex items-center justify-between rounded-md border px-4 py-3 text-sm"
                :class="flashSuccess
                    ? 'border-teal-200 bg-teal-50 text-teal-800 dark:border-teal-800 dark:bg-teal-900/30 dark:text-teal-200'
                    : 'border-red-200 bg-red-50 text-red-800 dark:border-red-800 dark:bg-red-900/30 dark:text-red-200'">
                <span>{{ flashSuccess || flashError }}</span>
                <button @click="dismissed = true" class="ml-4 opacity-70 hover:opacity-100">✕</button>
            </div>

            <div class="rounded-2xl bg-white p-8 shadow-sm dark:bg-slate-800">
                <p class="text-sm uppercase tracking-wider text-slate-500 dark:text-slate-400">Hola {{ appointment.patient.first_name }},</p>
                <h1 class="mt-2 text-2xl font-bold sm:text-3xl">Tu cita con {{ appointment.user.name }}</h1>

                <div class="mt-6 flex items-center gap-3">
                    <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide" :class="statusBadge">
                        <span class="h-2 w-2 rounded-full" :style="{ backgroundColor: appointment.service.color }"></span>
                        {{ statusLabels[appointment.status] }}
                    </span>
                </div>

                <dl class="mt-8 divide-y divide-slate-200 border-t border-slate-200 dark:divide-slate-700 dark:border-slate-700">
                    <div class="grid grid-cols-3 gap-4 py-4">
                        <dt class="text-sm text-slate-500 dark:text-slate-400">Servicio</dt>
                        <dd class="col-span-2 text-sm font-medium">{{ appointment.service.name }} <span class="text-slate-500">({{ appointment.service.duration_minutes }} min)</span></dd>
                    </div>
                    <div class="grid grid-cols-3 gap-4 py-4">
                        <dt class="text-sm text-slate-500 dark:text-slate-400">Día</dt>
                        <dd class="col-span-2 text-sm font-medium capitalize">{{ formattedDate }}</dd>
                    </div>
                    <div class="grid grid-cols-3 gap-4 py-4">
                        <dt class="text-sm text-slate-500 dark:text-slate-400">Hora</dt>
                        <dd class="col-span-2 text-sm font-medium">{{ formattedTime }}</dd>
                    </div>
                </dl>

                <div v-if="canConfirm || canCancel" class="mt-8 flex flex-wrap gap-3">
                    <button
                        v-if="canConfirm"
                        @click="confirm"
                        :disabled="processing"
                        class="flex-1 rounded-lg bg-teal-600 px-6 py-3 text-base font-semibold text-white shadow-sm hover:bg-teal-700 disabled:opacity-50 sm:flex-none"
                    >
                        Confirmar cita
                    </button>
                    <button
                        v-if="canCancel"
                        @click="cancel"
                        :disabled="processing"
                        class="flex-1 rounded-lg border border-slate-300 px-6 py-3 text-base font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-50 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-700 sm:flex-none"
                    >
                        Cancelar cita
                    </button>
                </div>

                <p v-else class="mt-8 text-sm text-slate-500 dark:text-slate-400">
                    Esta cita ya no admite cambios. Si necesitas reprogramarla, contacta directamente con {{ appointment.user.name }}.
                </p>
            </div>

            <p class="mt-6 text-center text-xs text-slate-500 dark:text-slate-500">
                Citafy · Gestión de citas para profesionales sanitarios
            </p>
        </main>
    </div>
</template>
