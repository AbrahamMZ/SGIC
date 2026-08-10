<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Paginated } from '@/types';

interface PaymentRow {
    id: number;
    payment_month: number;
    payment_year: number;
    amount: number | string;
    status: string;
    due_date: string;
    student?: { first_name: string; last_name: string } | null;
}

const props = defineProps<{
    payments: Paginated<PaymentRow>;
    filters: { status?: string | null; payment_month?: number | string | null; payment_year?: number | string | null };
    statuses: string[];
    defaultAmount: number;
}>();

const applyFilters = (overrides: Record<string, unknown> = {}): void => {
    router.get(
        '/finance/maintenance',
        {
            status: props.filters.status || undefined,
            payment_month: props.filters.payment_month || undefined,
            payment_year: props.filters.payment_year || undefined,
            ...overrides,
        },
        { preserveState: true, replace: true },
    );
};
</script>

<template>
    <AppLayout title="Mantenimiento">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Mantenimiento mensual</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Default ${{ Number(defaultAmount).toFixed(2) }} / mes por estudiante
                </p>
            </div>
            <Link :href="route('finance.maintenance.create')" class="text-decoration-none">
                <v-btn color="primary" prepend-icon="mdi-plus">Registrar pago</v-btn>
            </Link>
        </div>

        <v-card class="mb-4">
            <v-card-text class="d-flex flex-wrap ga-3">
                <v-select
                    :model-value="filters.status ?? null"
                    :items="statuses"
                    label="Estado"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 160px"
                    @update:model-value="(v) => applyFilters({ status: v || undefined })"
                />
                <v-text-field
                    :model-value="filters.payment_month ?? ''"
                    label="Mes"
                    type="number"
                    density="compact"
                    hide-details
                    style="max-width: 100px"
                    @update:model-value="(v) => applyFilters({ payment_month: v || undefined })"
                />
                <v-text-field
                    :model-value="filters.payment_year ?? ''"
                    label="Año"
                    type="number"
                    density="compact"
                    hide-details
                    style="max-width: 120px"
                    @update:model-value="(v) => applyFilters({ payment_year: v || undefined })"
                />
            </v-card-text>
        </v-card>

        <v-card>
            <v-data-table
                :headers="[
                    { title: 'Estudiante', key: 'student' },
                    { title: 'Periodo', key: 'period' },
                    { title: 'Monto', key: 'amount' },
                    { title: 'Estado', key: 'status' },
                    { title: 'Acciones', key: 'actions', sortable: false },
                ]"
                :items="payments.data"
                :items-per-page="-1"
                hide-default-footer
            >
                <template #item.student="{ item }">
                    {{ item.student ? `${item.student.first_name} ${item.student.last_name}` : '—' }}
                </template>
                <template #item.period="{ item }">
                    {{ item.payment_month }}/{{ item.payment_year }}
                </template>
                <template #item.amount="{ item }">
                    ${{ Number(item.amount).toFixed(2) }}
                </template>
                <template #item.actions="{ item }">
                    <Link :href="route('finance.maintenance.show', item.id)" class="text-decoration-none">
                        <v-btn icon="mdi-eye" size="small" variant="text" color="primary" />
                    </Link>
                </template>
            </v-data-table>
        </v-card>
    </AppLayout>
</template>
