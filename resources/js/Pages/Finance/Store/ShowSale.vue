<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps<{
    sale: {
        id: number;
        sale_date: string;
        sale_time: string;
        total_amount: number | string;
        payment_method: string;
        payment_received: number | string;
        change_returned: number | string;
        items?: Array<{
            id: number;
            product_name: string;
            quantity: number;
            unit_price: number | string;
            subtotal: number | string;
        }>;
        cashier?: { name: string; last_name: string } | null;
        transaction?: { receipt_number?: string | null } | null;
    };
}>();
</script>

<template>
    <AppLayout title="Detalle de venta">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <h1 class="text-h4 font-weight-bold text-primary mb-0">Venta #{{ sale.id }}</h1>
            <Link :href="route('finance.store.index')" class="text-decoration-none">
                <v-btn variant="tonal">Volver</v-btn>
            </Link>
        </div>
        <v-card max-width="720">
            <v-card-text>
                <p>Fecha: {{ sale.sale_date }} {{ sale.sale_time }}</p>
                <p>Total: ${{ Number(sale.total_amount).toFixed(2) }}</p>
                <p>Recibido: ${{ Number(sale.payment_received).toFixed(2) }}</p>
                <p>Cambio: ${{ Number(sale.change_returned).toFixed(2) }}</p>
                <p>Recibo: {{ sale.transaction?.receipt_number ?? '—' }}</p>
                <v-divider class="my-4" />
                <v-list>
                    <v-list-item
                        v-for="item in sale.items ?? []"
                        :key="item.id"
                        :title="item.product_name"
                        :subtitle="`${item.quantity} × $${Number(item.unit_price).toFixed(2)} = $${Number(item.subtotal).toFixed(2)}`"
                    />
                </v-list>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
