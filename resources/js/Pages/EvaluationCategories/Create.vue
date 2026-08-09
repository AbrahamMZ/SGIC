<script setup lang="ts">
import { computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { ParishSummary } from '@/types';

const props = defineProps<{
    parishes: ParishSummary[];
    canCreateGlobal: boolean;
    defaultParishId: number | null;
}>();

const form = useForm({
    parish_id: props.defaultParishId,
    is_global: false,
    name: '',
    weight: 20,
    description: '',
    is_active: true,
});

const submit = (): void => {
    form.post('/evaluation-categories');
};

const parishDisabled = computed(() => form.is_global || !props.canCreateGlobal);
</script>

<template>
    <AppLayout title="Nueva categoría">
        <div class="mb-6">
            <h1 class="text-h4 font-weight-bold text-primary mb-1">Nueva categoría</h1>
            <p class="text-body-2 text-medium-emphasis mb-0">
                Define nombre y peso. Recuerda que el set usado en una evaluación debe sumar 100.
            </p>
        </div>

        <v-card max-width="720">
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-switch
                        v-if="canCreateGlobal"
                        v-model="form.is_global"
                        label="Plantilla global (sin parroquia)"
                        color="primary"
                        class="mb-2"
                    />

                    <v-select
                        v-model="form.parish_id"
                        :items="parishes"
                        item-title="name"
                        item-value="id"
                        label="Parroquia"
                        :disabled="parishDisabled"
                        :error-messages="form.errors.parish_id"
                        class="mb-2"
                    />

                    <v-text-field
                        v-model="form.name"
                        label="Nombre"
                        :error-messages="form.errors.name"
                        class="mb-2"
                    />

                    <v-text-field
                        v-model.number="form.weight"
                        type="number"
                        step="0.01"
                        min="0"
                        max="100"
                        label="Peso (%)"
                        :error-messages="form.errors.weight"
                        class="mb-2"
                    />

                    <v-textarea
                        v-model="form.description"
                        label="Descripción"
                        :error-messages="form.errors.description"
                        rows="3"
                        class="mb-4"
                    />

                    <div class="d-flex ga-3">
                        <v-btn color="primary" type="submit" :loading="form.processing">
                            Guardar
                        </v-btn>
                        <v-btn variant="text" href="/evaluation-categories">Cancelar</v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
