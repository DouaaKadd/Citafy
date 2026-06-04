<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import axios from 'axios';
import FullCalendar from '@fullcalendar/vue3';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import esLocale from '@fullcalendar/core/locales/es';

const props = defineProps({
    appointments: Array,
    patients: Array,
    services: Array,
});

const calendarRef = ref(null);
const modalOpen = ref(false);
const isEdit = ref(false);
const editingId = ref(null);

const STATUS_LABELS = {
    scheduled: 'Programada',
    confirmed: 'Confirmada',
    cancelled: 'Cancelada',
    completed: 'Realizada',
};

const form = useForm({
    patient_id: '',
    service_id: '',
    starts_at: '',
    status: 'scheduled',
    notes: '',
});

const events = computed(() => props.appointments.map((a) => ({
    id: String(a.id),
    title: `${a.patient.first_name} ${a.patient.last_name} · ${a.service.name}`,
    start: a.starts_at,
    end: a.ends_at,
    backgroundColor: a.service.color,
    borderColor: a.service.color,
    textColor: '#ffffff',
    classNames: a.status === 'cancelled' ? ['line-through', 'opacity-60'] : (a.status === 'completed' ? ['opacity-70'] : []),
    extendedProps: { appointment: a },
})));

const calendarOptions = computed(() => ({
    plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
    locale: esLocale,
    initialView: 'timeGridWeek',
    slotMinTime: '07:00:00',
    slotMaxTime: '22:00:00',
    slotDuration: '00:15:00',
    snapDuration: '00:05:00',
    allDaySlot: false,
    weekends: true,
    firstDay: 1,
    nowIndicator: true,
    height: 'auto',
    headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay',
    },
    buttonText: {
        today: 'Hoy',
        month: 'Mes',
        week: 'Semana',
        day: 'Día',
    },
    editable: true,
    selectable: true,
    selectMirror: true,
    events: events.value,
    select: (info) => openCreate(info.start),
    eventClick: (info) => openEdit(info.event.extendedProps.appointment),
    eventDrop: handleMove,
    eventResize: handleMove,
}));

function pad(n) { return String(n).padStart(2, '0'); }
function toDatetimeLocal(date) {
    const d = date instanceof Date ? date : new Date(date);
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
}

function openCreate(start) {
    if (props.patients.length === 0 || props.services.length === 0) {
        alert('Crea al menos un paciente y un servicio activo antes de crear citas.');
        return;
    }
    isEdit.value = false;
    editingId.value = null;
    form.reset();
    form.clearErrors();
    form.patient_id = '';
    form.service_id = props.services[0]?.id ?? '';
    form.starts_at = toDatetimeLocal(start);
    form.status = 'scheduled';
    form.notes = '';
    modalOpen.value = true;
}

function openEdit(appointment) {
    isEdit.value = true;
    editingId.value = appointment.id;
    form.clearErrors();
    form.patient_id = appointment.patient.id;
    form.service_id = appointment.service.id;
    form.starts_at = toDatetimeLocal(appointment.starts_at);
    form.status = appointment.status;
    form.notes = appointment.notes ?? '';
    modalOpen.value = true;
}

function submit() {
    const onSuccess = () => {
        modalOpen.value = false;
        router.reload({ only: ['appointments'] });
    };
    if (isEdit.value) {
        form.patch(route('appointments.update', editingId.value), { preserveScroll: true, onSuccess });
    } else {
        form.post(route('appointments.store'), { preserveScroll: true, onSuccess });
    }
}

function destroy() {
    if (!confirm('¿Eliminar esta cita? Esta acción no se puede deshacer.')) return;
    router.delete(route('appointments.destroy', editingId.value), {
        preserveScroll: true,
        onSuccess: () => {
            modalOpen.value = false;
            router.reload({ only: ['appointments'] });
        },
    });
}

async function handleMove(info) {
    try {
        await axios.patch(route('appointments.move', info.event.id), {
            starts_at: info.event.start.toISOString(),
            ends_at: info.event.end.toISOString(),
        });
    } catch (e) {
        info.revert();
        alert('No se pudo mover la cita. Inténtalo de nuevo.');
    }
}

const setupRequired = computed(() => props.patients.length === 0 || props.services.length === 0);
</script>

<template>
    <Head title="Calendario" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Calendario
                </h2>
                <button
                    @click="openCreate(new Date())"
                    :disabled="setupRequired"
                    class="rounded-md bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-700 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    + Nueva cita
                </button>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl space-y-4 sm:px-6 lg:px-8">
                <div v-if="setupRequired" class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 dark:border-amber-800 dark:bg-amber-900/30 dark:text-amber-200">
                    Antes de crear citas necesitas:
                    <span v-if="patients.length === 0">
                        al menos un <Link :href="route('patients.create')" class="font-semibold underline">paciente</Link>
                    </span>
                    <span v-if="patients.length === 0 && services.length === 0"> y </span>
                    <span v-if="services.length === 0">
                        un <Link :href="route('services.create')" class="font-semibold underline">servicio activo</Link>
                    </span>.
                </div>

                <div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800">
                    <FullCalendar ref="calendarRef" :options="calendarOptions" />
                </div>
            </div>
        </div>

        <Modal :show="modalOpen" max-width="lg" @close="modalOpen = false">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                    {{ isEdit ? 'Editar cita' : 'Nueva cita' }}
                </h3>

                <form @submit.prevent="submit" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Paciente *</label>
                        <select
                            v-model="form.patient_id"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                        >
                            <option value="" disabled>Selecciona un paciente</option>
                            <option v-for="p in patients" :key="p.id" :value="p.id">
                                {{ p.last_name }}, {{ p.first_name }}
                            </option>
                        </select>
                        <p v-if="form.errors.patient_id" class="mt-1 text-sm text-red-600">{{ form.errors.patient_id }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Servicio *</label>
                        <select
                            v-model="form.service_id"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                        >
                            <option value="" disabled>Selecciona un servicio</option>
                            <option v-for="s in services" :key="s.id" :value="s.id">
                                {{ s.name }} ({{ s.duration_minutes }} min · {{ s.price }} €)
                            </option>
                        </select>
                        <p v-if="form.errors.service_id" class="mt-1 text-sm text-red-600">{{ form.errors.service_id }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fecha y hora *</label>
                        <input
                            v-model="form.starts_at"
                            type="datetime-local"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                        />
                        <p v-if="form.errors.starts_at" class="mt-1 text-sm text-red-600">{{ form.errors.starts_at }}</p>
                        <p class="mt-1 text-xs text-gray-500">La duración se toma del servicio elegido.</p>
                    </div>

                    <div v-if="isEdit">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Estado</label>
                        <select
                            v-model="form.status"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                        >
                            <option v-for="(label, key) in STATUS_LABELS" :key="key" :value="key">{{ label }}</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Notas</label>
                        <textarea
                            v-model="form.notes"
                            rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                        ></textarea>
                    </div>

                    <div class="flex items-center justify-between gap-3 pt-2">
                        <button
                            v-if="isEdit"
                            type="button"
                            @click="destroy"
                            class="text-sm text-red-600 hover:text-red-700"
                        >
                            Eliminar
                        </button>
                        <div class="ml-auto flex gap-3">
                            <button
                                type="button"
                                @click="modalOpen = false"
                                class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-600 dark:hover:bg-gray-700"
                            >
                                Cancelar
                            </button>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="rounded-md bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-700 disabled:opacity-50"
                            >
                                {{ form.processing ? 'Guardando...' : (isEdit ? 'Guardar cambios' : 'Crear cita') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>

<style>
.fc .fc-button {
    background-color: rgb(13 148 136 / 1);
    border-color: rgb(13 148 136 / 1);
}
.fc .fc-button:hover,
.fc .fc-button-primary:not(:disabled).fc-button-active,
.fc .fc-button-primary:not(:disabled):active {
    background-color: rgb(15 118 110 / 1);
    border-color: rgb(15 118 110 / 1);
}
.fc-event {
    cursor: pointer;
    padding: 2px 4px;
}
</style>
