<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PatientForm from '@/Components/PatientForm.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    birthdate: '',
    notes: '',
});

const submit = () => form.post(route('patients.store'));
</script>

<template>
    <Head title="Nuevo paciente" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link :href="route('patients.index')" class="text-sm text-gray-500 hover:text-teal-600 dark:text-gray-400">← Pacientes</Link>
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Nuevo paciente
                </h2>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800 sm:p-8">
                    <PatientForm :form="form" submit-label="Crear paciente" @submit="submit" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
