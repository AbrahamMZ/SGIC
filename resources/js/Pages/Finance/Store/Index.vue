<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Paginated } from '@/types';

interface ProductRow {
    id: number;
    product_name: string;
    category?: string | null;
    unit_price: number | string;
    stock_quantity: number;
    is_active: boolean;
}

interface SaleRow {
    id: number;
    sale_date: string;
    total_amount: number | string;
    payment_method: string;
    cashier?: { name: string; last_name: string } | null;
}

defineProps<{
    products: Paginated<ProductRow>;
    sales: Paginated<SaleRow>;
    filters: { active_only?: boolean };
    categories: string[];
}>();

const deactivate = (row: ProductRow): void => {
    if (!confirm(`¿Desactivar "${row.product_name}"?`)) {
        return;
    }
    router.delete(route('finance.store.products.destroy', row.id));
};
</script>

<template>
    <AppLayout title="Cooperativa">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Cooperativa / tienda</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">Inventario lite y ventas</p>
            </div>
            <div class="d-flex ga-2">
                <Link :href="route('finance.store.products.create')" class="text-decoration-none">
                    <v-btn variant="tonal" prepend-icon="mdi-package-variant">Producto</v-btn>
                </Link>
                <Link :href="route('finance.store.sales.create')" class="text-decoration-none">
                    <v-btn color="primary" prepend-icon="mdi-cart">Venta</v-btn>
                </Link>
            </div>
        </div>

        <v-row>
            <v-col cols="12" md="6">
                <v-card>
                    <v-card-title>Productos</v-card-title>
                    <v-data-table
                        :headers="[
                            { title: 'Nombre', key: 'product_name' },
                            { title: 'Precio', key: 'unit_price' },
                            { title: 'Stock', key: 'stock_quantity' },
                            { title: '', key: 'actions', sortable: false },
                        ]"
                        :items="products.data"
                        :items-per-page="-1"
                        hide-default-footer
                    >
                        <template #item.unit_price="{ item }">
                            ${{ Number(item.unit_price).toFixed(2) }}
                        </template>
                        <template #item.actions="{ item }">
                            <v-btn
                                v-if="item.is_active"
                                icon="mdi-cancel"
                                size="small"
                                variant="text"
                                color="error"
                                @click="deactivate(item)"
                            />
                        </template>
                    </v-data-table>
                </v-card>
            </v-col>
            <v-col cols="12" md="6">
                <v-card>
                    <v-card-title>Ventas recientes</v-card-title>
                    <v-data-table
                        :headers="[
                            { title: 'Fecha', key: 'sale_date' },
                            { title: 'Total', key: 'total_amount' },
                            { title: 'Cajero', key: 'cashier' },
                            { title: '', key: 'actions', sortable: false },
                        ]"
                        :items="sales.data"
                        :items-per-page="-1"
                        hide-default-footer
                    >
                        <template #item.total_amount="{ item }">
                            ${{ Number(item.total_amount).toFixed(2) }}
                        </template>
                        <template #item.cashier="{ item }">
                            {{ item.cashier ? `${item.cashier.name} ${item.cashier.last_name}` : '—' }}
                        </template>
                        <template #item.actions="{ item }">
                            <Link :href="route('finance.store.show-sale', item.id)" class="text-decoration-none">
                                <v-btn icon="mdi-eye" size="small" variant="text" color="primary" />
                            </Link>
                        </template>
                    </v-data-table>
                </v-card>
            </v-col>
        </v-row>
    </AppLayout>
</template>
