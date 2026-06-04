<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    services: Object,
});

const destroy = (service) => {
    if (!confirm(`¿Eliminar el servicio "${service.name}"? Esta acción no se puede deshacer.`)) {
        return;
    }
    router.delete(route('services.destroy', service.id), {
        preserveScroll: true,
    });
};

const formatPrice = (price) => new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' }).format(price);
</script>

<template>
    <Head title="Servicios" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Servicios
                </h2>
                <Link
                    :href="route('services.create')"
                    class="rounded-md bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-700"
                >
                    + Nuevo servicio
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-4 sm:px-6 lg:px-8">
                <div v-if="services.data.length === 0" class="rounded-lg border border-dashed border-gray-300 bg-white p-12 text-center dark:border-gray-700 dark:bg-gray-800">
                    <p class="text-gray-500 dark:text-gray-400">
                        Aún no has definido servicios. <Link :href="route('services.create')" class="text-teal-600 hover:underline">Crea el primero</Link>.
                    </p>
                    <p class="mt-2 text-sm text-gray-400">Ejemplos: "Primera visita", "Sesión de fisioterapia", "Punción seca".</p>
                </div>

                <div v-else class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="service in services.data"
                        :key="service.id"
                        class="rounded-lg bg-white p-5 shadow-sm dark:bg-gray-800"
                        :class="{ 'opacity-60': !service.active }"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="h-3 w-3 shrink-0 rounded-full" :style="{ backgroundColor: service.color }"></span>
                                <h3 class="truncate text-base font-semibold text-gray-900 dark:text-gray-100">
                                    {{ service.name }}
                                </h3>
                            </div>
                            <span v-if="!service.active" class="shrink-0 rounded-full bg-gray-200 px-2 py-0.5 text-xs text-gray-700 dark:bg-gray-700 dark:text-gray-300">
                                Inactivo
                            </span>
                        </div>

                        <div class="mt-4 flex items-baseline justify-between text-sm">
                            <span class="text-gray-500 dark:text-gray-400">{{ service.duration_minutes }} min</span>
                            <span class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ formatPrice(service.price) }}</span>
                        </div>

                        <div class="mt-4 flex items-center justify-end gap-3 text-sm">
                            <Link :href="route('services.edit', service.id)" class="text-teal-600 hover:text-teal-700">Editar</Link>
                            <button @click="destroy(service)" class="text-red-600 hover:text-red-700">Eliminar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
