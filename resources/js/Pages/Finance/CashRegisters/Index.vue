<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Paginated } from '@/types';

interface RegisterRow {
    id: number;
    register_date: string;
    opening_balance: number | string;
    expected_balance: number | string;
    actual_balance?: number | string | null;
    balance_difference?: number | string | null;
    is_closed: boolean;
    user?: { name: string; last_name: string } | null;
}

defineProps<{
    registers: Paginated<RegisterRow>;
    filters: { is_closed?: string | boolean | null };
    maxVariance: number;
}>();
</script>

<template>
    <AppLayout title="Caja">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Cierres de caja</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Diferencia máxima sin motivo: ${{ Number(maxVariance).toFixed(2) }}
                </p>
            </div>
            <Link :href="route('finance.cash-registers.create')" class="text-decoration-none">
                <v-btn color="primary" prepend-icon="mdi-plus">Abrir caja</v-btn>
            </Link>
        </div>

        <v-card>
            <v-data-table
                :headers="[
                    { title: 'Fecha', key: 'register_date' },
                    { title: 'Tesorera', key: 'user' },
                    { title: 'Apertura', key: 'opening_balance' },
                    { title: 'Esperado', key: 'expected_balance' },
                    { title: 'Diferencia', key: 'balance_difference' },
                    { title: 'Estado', key: 'is_closed' },
                    { title: 'Acciones', key: 'actions', sortable: false },
                ]"
                :items="registers.data"
                :items-per-page="-1"
                hide-default-footer
            >
                <template #item.user="{ item }">
                    {{ item.user ? `${item.user.name} ${item.user.last_name}` : '—' }}
                </template>
                <template #item.opening_balance="{ item }">
                    ${{ Number(item.opening_balance).toFixed(2) }}
                </template>
                <template #item.expected_balance="{ item }">
                    ${{ Number(item.expected_balance).toFixed(2) }}
                </template>
                <template #item.balance_difference="{ item }">
                    {{
                        item.balance_difference != null
                            ? `$${Number(item.balance_difference).toFixed(2)}`
                            : '—'
                    }}
                </template>
                <template #item.is_closed="{ item }">
                    <v-chip size="small" :color="item.is_closed ? 'success' : 'info'" variant="tonal">
                        {{ item.is_closed ? 'Cerrada' : 'Abierta' }}
                    </v-chip>
                </template>
                <template #item.actions="{ item }">
                    <Link :href="route('finance.cash-registers.show', item.id)" class="text-decoration-none">
                        <v-btn icon="mdi-eye" size="small" variant="text" color="primary" />
                    </Link>
                </template>
            </v-data-table>
        </v-card>
    </AppLayout>
</template>
