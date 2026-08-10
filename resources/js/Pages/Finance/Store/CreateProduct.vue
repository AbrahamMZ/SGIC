<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { ParishSummary } from '@/types';

const props = defineProps<{
    parishes: ParishSummary[];
    defaultParishId: number | null;
    categories: string[];
}>();

const form = useForm({
    parish_id: props.defaultParishId,
    product_name: '',
    category: 'snack',
    description: '',
    unit_price: 10,
    cost_price: 5,
    stock_quantity: 20,
    minimum_stock: 10,
    unit_of_measure: 'piece',
    barcode: '',
    is_active: true,
});

const submit = (): void => {
    form.post(route('finance.store.products.store'));
};
</script>

<template>
    <AppLayout title="Nuevo producto">
        <h1 class="text-h4 font-weight-bold text-primary mb-6">Nuevo producto</h1>
        <v-card max-width="640">
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-select
                        v-if="parishes.length"
                        v-model="form.parish_id"
                        :items="parishes"
                        item-title="name"
                        item-value="id"
                        label="Parroquia"
                        class="mb-3"
                    />
                    <v-text-field
                        v-model="form.product_name"
                        label="Nombre"
                        class="mb-3"
                        :error-messages="form.errors.product_name"
                    />
                    <v-select v-model="form.category" :items="categories" label="Categoría" class="mb-3" />
                    <v-text-field
                        v-model.number="form.unit_price"
                        label="Precio venta"
                        type="number"
                        step="0.01"
                        class="mb-3"
                        :error-messages="form.errors.unit_price"
                    />
                    <v-text-field
                        v-model.number="form.cost_price"
                        label="Costo"
                        type="number"
                        step="0.01"
                        class="mb-3"
                    />
                    <v-text-field
                        v-model.number="form.stock_quantity"
                        label="Stock"
                        type="number"
                        class="mb-4"
                        :error-messages="form.errors.stock_quantity"
                    />
                    <div class="d-flex ga-3">
                        <v-btn type="submit" color="primary" :loading="form.processing">Guardar</v-btn>
                        <v-btn variant="text" :href="route('finance.store.index')" tag="a">Cancelar</v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
