<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { ParishSummary } from '@/types';

const props = defineProps<{
    parishes: ParishSummary[];
    types: string[];
    categories: string[];
    defaultParishId: number | null;
}>();

const form = useForm({
    parish_id: props.defaultParishId,
    name: '',
    code: '',
    type: 'income',
    category: 'other',
    default_amount: null as number | null,
    requires_student: false,
    requires_receipt: true,
    sort_order: 0,
    is_active: true,
});

const typeItems = props.types.map((t) => ({
    title: t === 'income' ? 'Ingreso' : 'Gasto',
    value: t,
}));

const submit = (): void => {
    form.post(route('finance.concepts.store'));
};
</script>

<template>
    <AppLayout title="Nuevo concepto">
        <h1 class="text-h4 font-weight-bold text-primary mb-6">Nuevo concepto financiero</h1>
        <v-card max-width="640">
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-select
                        v-if="parishes.length"
                        v-model="form.parish_id"
                        :items="parishes"
                        item-title="name"
                        item-value="id"
                        label="Parroquia (vacío = global)"
                        clearable
                        class="mb-3"
                        :error-messages="form.errors.parish_id"
                    />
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
                    <v-switch v-model="form.requires_receipt" label="Requiere recibo" color="primary" class="mb-4" />
                    <div class="d-flex ga-3">
                        <v-btn type="submit" color="primary" :loading="form.processing">Guardar</v-btn>
                        <v-btn variant="text" :href="route('finance.concepts.index')" tag="a">Cancelar</v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
