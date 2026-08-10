<script setup lang="ts">
import { computed, ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface ProductOption {
    id: number;
    product_name: string;
    unit_price: number | string;
    stock_quantity: number;
}

interface StudentOption {
    id: number;
    first_name: string;
    last_name: string;
}

const props = defineProps<{
    products: ProductOption[];
    students: StudentOption[];
    paymentMethods: string[];
    defaultParishId: number | null;
}>();

const selectedProductId = ref<number | null>(null);
const selectedQty = ref(1);

const form = useForm({
    parish_id: props.defaultParishId,
    student_id: null as number | null,
    payment_method: 'cash',
    payment_received: 0,
    notes: '',
    items: [] as Array<{ product_id: number; quantity: number }>,
});

const cartLines = computed(() =>
    form.items.map((item) => {
        const product = props.products.find((p) => p.id === item.product_id);
        const unit = Number(product?.unit_price ?? 0);
        return {
            ...item,
            name: product?.product_name ?? `#${item.product_id}`,
            unit_price: unit,
            subtotal: unit * item.quantity,
        };
    }),
);

const total = computed(() => cartLines.value.reduce((sum, line) => sum + line.subtotal, 0));

const addItem = (): void => {
    if (!selectedProductId.value) {
        return;
    }
    const existing = form.items.find((i) => i.product_id === selectedProductId.value);
    if (existing) {
        existing.quantity += selectedQty.value;
    } else {
        form.items.push({ product_id: selectedProductId.value, quantity: selectedQty.value });
    }
    form.payment_received = total.value;
    selectedQty.value = 1;
};

const submit = (): void => {
    form.payment_received = form.payment_received || total.value;
    form.post(route('finance.store.sales.store'));
};
</script>

<template>
    <AppLayout title="Nueva venta">
        <h1 class="text-h4 font-weight-bold text-primary mb-6">Registrar venta</h1>
        <v-card max-width="720">
            <v-card-text>
                <div class="d-flex flex-wrap ga-3 mb-4 align-end">
                    <v-select
                        v-model="selectedProductId"
                        :items="products.map((p) => ({ title: `${p.product_name} ($${Number(p.unit_price).toFixed(2)})`, value: p.id }))"
                        label="Producto"
                        style="min-width: 240px"
                    />
                    <v-text-field v-model.number="selectedQty" label="Cantidad" type="number" min="1" style="max-width: 120px" />
                    <v-btn color="secondary" @click="addItem">Agregar</v-btn>
                </div>

                <v-list class="mb-4">
                    <v-list-item
                        v-for="line in cartLines"
                        :key="line.product_id"
                        :title="line.name"
                        :subtitle="`${line.quantity} × $${line.unit_price.toFixed(2)} = $${line.subtotal.toFixed(2)}`"
                    />
                    <v-list-item v-if="cartLines.length === 0" title="Sin productos en la venta" />
                </v-list>
                <p v-if="form.errors.items" class="text-error text-body-2">{{ form.errors.items }}</p>

                <v-form @submit.prevent="submit">
                    <p class="text-h6 mb-3">Total: ${{ total.toFixed(2) }}</p>
                    <v-select
                        v-model="form.payment_method"
                        :items="paymentMethods"
                        label="Método de pago"
                        class="mb-3"
                    />
                    <v-text-field
                        v-model.number="form.payment_received"
                        label="Monto recibido"
                        type="number"
                        step="0.01"
                        class="mb-4"
                        :error-messages="form.errors.payment_received"
                    />
                    <div class="d-flex ga-3">
                        <v-btn type="submit" color="primary" :loading="form.processing" :disabled="form.items.length === 0">
                            Cobrar
                        </v-btn>
                        <v-btn variant="text" :href="route('finance.store.index')" tag="a">Cancelar</v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
