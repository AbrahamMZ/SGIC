<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Paginated } from '@/types';

interface TxRow {
    id: number;
    receipt_number?: string | null;
    amount: number | string;
    type: string;
    status: string;
    transaction_date: string;
    concept?: { name: string } | null;
    student?: { first_name: string; last_name: string } | null;
}

const props = defineProps<{
    transactions: Paginated<TxRow>;
    filters: { search?: string | null; type?: string | null; status?: string | null };
    types: string[];
    statuses: string[];
}>();

const applyFilters = (overrides: Record<string, unknown> = {}): void => {
    router.get(
        '/finance/transactions',
        {
            search: props.filters.search || undefined,
            type: props.filters.type || undefined,
            status: props.filters.status || undefined,
            ...overrides,
        },
        { preserveState: true, replace: true },
    );
};
</script>

<template>
    <AppLayout title="Transacciones">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Transacciones</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">Recibos consecutivos de ingresos y gastos</p>
            </div>
            <Link :href="route('finance.transactions.create')" class="text-decoration-none">
                <v-btn color="primary" prepend-icon="mdi-plus">Nueva transacción</v-btn>
            </Link>
        </div>

        <v-card class="mb-4">
            <v-card-text class="d-flex flex-wrap ga-3">
                <v-text-field
                    :model-value="filters.search ?? ''"
                    label="Buscar recibo"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 220px"
                    @update:model-value="(v) => applyFilters({ search: v || undefined })"
                />
                <v-select
                    :model-value="filters.type ?? null"
                    :items="types.map((t) => ({ title: t === 'income' ? 'Ingreso' : 'Gasto', value: t }))"
                    label="Tipo"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 160px"
                    @update:model-value="(v) => applyFilters({ type: v || undefined })"
                />
            </v-card-text>
        </v-card>

        <v-card>
            <v-data-table
                :headers="[
                    { title: 'Recibo', key: 'receipt_number' },
                    { title: 'Concepto', key: 'concept' },
                    { title: 'Monto', key: 'amount' },
                    { title: 'Fecha', key: 'transaction_date' },
                    { title: 'Estado', key: 'status' },
                    { title: 'Acciones', key: 'actions', sortable: false },
                ]"
                :items="transactions.data"
                :items-per-page="-1"
                hide-default-footer
            >
                <template #item.receipt_number="{ item }">
                    {{ item.receipt_number ?? '—' }}
                </template>
                <template #item.concept="{ item }">
                    {{ item.concept?.name ?? '—' }}
                </template>
                <template #item.amount="{ item }">
                    ${{ Number(item.amount).toFixed(2) }}
                </template>
                <template #item.actions="{ item }">
                    <Link :href="route('finance.transactions.show', item.id)" class="text-decoration-none">
                        <v-btn icon="mdi-eye" size="small" variant="text" color="primary" />
                    </Link>
                </template>
            </v-data-table>
        </v-card>
    </AppLayout>
</template>
