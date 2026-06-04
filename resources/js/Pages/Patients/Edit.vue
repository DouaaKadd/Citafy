<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PatientForm from '@/Components/PatientForm.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    patient: Object,
});

const form = useForm({
    first_name: props.patient.first_name,
    last_name: props.patient.last_name,
    email: props.patient.email ?? '',
    phone: props.patient.phone ?? '',
    birthdate: props.patient.birthdate ? props.patient.birthdate.substring(0, 10) : '',
    notes: props.patient.notes ?? '',
});

const submit = () => form.put(route('patients.update', props.patient.id));
</script>

<template>
    <Head :title="`Editar ${patient.full_name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link :href="route('patients.index')" class="text-sm text-gray-500 hover:text-teal-600 dark:text-gray-400">← Pacientes</Link>
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Editar paciente
                </h2>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800 sm:p-8">
                    <PatientForm :form="form" submit-label="Guardar cambios" @submit="submit" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
