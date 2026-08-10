<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps<{
    concept: {
        id: number;
        name: string;
        code: string;
        type: string;
        category?: string | null;
        default_amount?: number | string | null;
        requires_student: boolean;
        requires_receipt: boolean;
        sort_order: number;
        is_active: boolean;
    };
    types: string[];
    categories: string[];
}>();

const form = useForm({
    name: props.concept.name,
    code: props.concept.code,
    type: props.concept.type,
    category: props.concept.category ?? 'other',
    default_amount: props.concept.default_amount != null ? Number(props.concept.default_amount) : null,
    requires_student: props.concept.requires_student,
    requires_receipt: props.concept.requires_receipt,
    sort_order: props.concept.sort_order,
    is_active: props.concept.is_active,
});

const typeItems = props.types.map((t) => ({
    title: t === 'income' ? 'Ingreso' : 'Gasto',
    value: t,
}));

const submit = (): void => {
    form.put(route('finance.concepts.update', props.concept.id));
};
</script>

<template>
    <AppLayout title="Editar concepto">
        <h1 class="text-h4 font-weight-bold text-primary mb-6">Editar concepto</h1>
        <v-card max-width="640">
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-text-field v-model="form.name" label="Nombre" class="mb-3" :error-messages="form.errors.name" />
                    <v-text-field v-model="form.code" label="Código" class="mb-3" :error-messages="form.errors.code" />
                    <v-select
                        v-model="form.type"
                        :items="typeItems"
                        label="Tipo"
                        class="mb-3"
                        :error-messages="form.errors.type"
                    />
                    <v-select
                        v-model="form.category"
                        :items="categories"
                        label="Categoría"
                        class="mb-3"
                        :error-messages="form.errors.category"
                    />
                    <v-text-field
                        v-model.number="form.default_amount"
                        label="Monto por defecto"
                        type="number"
                        step="0.01"
                        class="mb-3"
                        :error-messages="form.errors.default_amount"
                    />
                    <v-switch v-model="form.requires_student" label="Requiere estudiante" color="primary" class="mb-2" />
                    <v-switch v-model="form.is_active" label="Activo" color="primary" class="mb-4" />
                    <div class="d-flex ga-3">
                        <v-btn type="submit" color="primary" :loading="form.processing">Actualizar</v-btn>
                        <v-btn variant="text" :href="route('finance.concepts.index')" tag="a">Cancelar</v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
