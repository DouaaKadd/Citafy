<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    patients: Object,
    filters: Object,
});

const search = ref(props.filters?.q ?? '');
let searchTimer = null;

watch(search, (value) => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        router.get(route('patients.index'), { q: value }, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    }, 300);
});

const destroy = (patient) => {
    if (!confirm(`¿Eliminar al paciente "${patient.full_name}"? Esta acción no se puede deshacer.`)) {
        return;
    }
    router.delete(route('patients.destroy', patient.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Pacientes" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Pacientes
                </h2>
                <Link
                    :href="route('patients.create')"
                    class="rounded-md bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-700"
                >
                    + Nuevo paciente
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Buscar por nombre, email o teléfono..."
                        class="w-full max-w-md rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100"
                    />
                    <span class="text-sm text-gray-500 dark:text-gray-400">
                        {{ patients.total }} {{ patients.total === 1 ? 'paciente' : 'pacientes' }}
                    </span>
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Nombre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Teléfono</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            <tr v-if="patients.data.length === 0">
                                <td colspan="4" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                    No hay pacientes que mostrar. <Link :href="route('patients.create')" class="text-teal-600 hover:underline">Crea el primero</Link>.
                                </td>
                            </tr>
                            <tr v-for="patient in patients.data" :key="patient.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">
                                    {{ patient.full_name }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    {{ patient.email || '—' }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    {{ patient.phone || '—' }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm space-x-3">
                                    <Link :href="route('patients.edit', patient.id)" class="text-teal-600 hover:text-teal-700">Editar</Link>
                                    <button @click="destroy(patient)" class="text-red-600 hover:text-red-700">Eliminar</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="patients.last_page > 1" class="flex items-center justify-between rounded-lg bg-white px-4 py-3 shadow-sm dark:bg-gray-800">
                    <div class="text-sm text-gray-600 dark:text-gray-400">
                        Página {{ patients.current_page }} de {{ patients.last_page }}
                    </div>
                    <div class="space-x-1">
                        <Link
                            v-for="link in patients.links"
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
