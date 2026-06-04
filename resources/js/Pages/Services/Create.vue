<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ServiceForm from '@/Components/ServiceForm.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    duration_minutes: 30,
    price: 40,
    color: '#14b8a6',
    active: true,
});

const submit = () => form.post(route('services.store'));
</script>

<template>
    <Head title="Nuevo servicio" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link :href="route('services.index')" class="text-sm text-gray-500 hover:text-teal-600 dark:text-gray-400">← Servicios</Link>
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Nuevo servicio
                </h2>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800 sm:p-8">
                    <ServiceForm :form="form" submit-label="Crear servicio" @submit="submit" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
