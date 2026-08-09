<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { EvaluationCategory } from '@/types';

const props = defineProps<{
    category: EvaluationCategory;
}>();

const form = useForm({
    name: props.category.name,
    weight: Number(props.category.weight),
    description: props.category.description ?? '',
    is_active: props.category.is_active,
});

const submit = (): void => {
    form.put(`/evaluation-categories/${props.category.id}`);
};
</script>

<template>
    <AppLayout title="Editar categoría">
        <div class="mb-6">
            <h1 class="text-h4 font-weight-bold text-primary mb-1">Editar categoría</h1>
            <p class="text-body-2 text-medium-emphasis mb-0">
                {{ category.parish?.name ?? 'Plantilla global' }}
            </p>
        </div>

        <v-card max-width="720">
            <v-card-text>
                <v-form @submit.prevent="submit">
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
                        class="mb-2"
                    />

                    <v-switch
                        v-model="form.is_active"
                        label="Activa"
                        color="primary"
                        class="mb-4"
                    />

                    <div class="d-flex ga-3">
                        <v-btn color="primary" type="submit" :loading="form.processing">
                            Guardar cambios
                        </v-btn>
                        <v-btn variant="text" href="/evaluation-categories">Cancelar</v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
