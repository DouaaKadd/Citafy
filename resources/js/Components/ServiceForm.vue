<script setup>
defineProps({
    form: { type: Object, required: true },
    submitLabel: { type: String, default: 'Guardar' },
});

const emit = defineEmits(['submit']);

const colors = [
    '#14b8a6',
    '#3b82f6',
    '#8b5cf6',
    '#ec4899',
    '#f59e0b',
    '#10b981',
    '#ef4444',
    '#6366f1',
];
</script>

<template>
    <form @submit.prevent="emit('submit')" class="space-y-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre *</label>
            <input
                v-model="form.name"
                type="text"
                required
                autofocus
                placeholder="Primera visita, Sesión de fisioterapia, Punción seca..."
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
            />
            <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Duración (minutos) *</label>
                <input
                    v-model.number="form.duration_minutes"
                    type="number"
                    min="5"
                    max="480"
                    step="5"
                    required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                />
                <p v-if="form.errors.duration_minutes" class="mt-1 text-sm text-red-600">{{ form.errors.duration_minutes }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Precio (€) *</label>
                <input
                    v-model.number="form.price"
                    type="number"
                    min="0"
                    max="9999.99"
                    step="0.01"
                    required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                />
                <p v-if="form.errors.price" class="mt-1 text-sm text-red-600">{{ form.errors.price }}</p>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Color (se usará en el calendario)</label>
            <div class="mt-2 flex flex-wrap gap-2">
                <button
                    v-for="c in colors"
                    :key="c"
                    type="button"
                    @click="form.color = c"
                    :style="{ backgroundColor: c }"
                    class="h-9 w-9 rounded-full ring-2 ring-offset-2 transition dark:ring-offset-gray-800"
                    :class="form.color === c ? 'ring-gray-900 dark:ring-white' : 'ring-transparent hover:ring-gray-300'"
                    :aria-label="`Color ${c}`"
                ></button>
            </div>
            <p v-if="form.errors.color" class="mt-1 text-sm text-red-600">{{ form.errors.color }}</p>
        </div>

        <div class="flex items-center gap-2">
            <input
                id="active"
                v-model="form.active"
                type="checkbox"
                class="rounded border-gray-300 text-teal-600 focus:ring-teal-500 dark:border-gray-700 dark:bg-gray-900"
            />
            <label for="active" class="text-sm text-gray-700 dark:text-gray-300">Servicio activo (visible al crear citas)</label>
        </div>

        <div class="flex items-center justify-end gap-3">
            <button
                type="submit"
                :disabled="form.processing"
                class="rounded-md bg-teal-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-700 disabled:opacity-50"
            >
                {{ form.processing ? 'Guardando...' : submitLabel }}
            </button>
        </div>
    </form>
</template>
