<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Paginated } from '@/types';

interface ConceptRow {
    id: number;
    name: string;
    code: string;
    type: string;
    category?: string | null;
    default_amount?: number | string | null;
    is_active: boolean;
    parish?: { name: string } | null;
}

const props = defineProps<{
    concepts: Paginated<ConceptRow>;
    filters: { search?: string | null; type?: string | null; active_only?: boolean };
    types: string[];
    categories: string[];
}>();

const typeLabels: Record<string, string> = { income: 'Ingreso', expense: 'Gasto' };

const applyFilters = (overrides: Record<string, unknown> = {}): void => {
    router.get(
        '/finance/concepts',
        {
            search: props.filters.search || undefined,
            type: props.filters.type || undefined,
            active_only: props.filters.active_only ?? true,
            ...overrides,
        },
        { preserveState: true, replace: true },
    );
};

const deactivate = (row: ConceptRow): void => {
    if (!confirm(`¿Desactivar el concepto "${row.name}"?`)) {
        return;
    }
    router.delete(`/finance/concepts/${row.id}`);
};
</script>

<template>
    <AppLayout title="Conceptos financieros">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Conceptos</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">Ingresos y gastos parametrizables</p>
            </div>
            <Link :href="route('finance.concepts.create')" class="text-decoration-none">
                <v-btn color="primary" prepend-icon="mdi-plus">Nuevo concepto</v-btn>
            </Link>
        </div>

        <v-card class="mb-4">
            <v-card-text class="d-flex flex-wrap ga-3">
                <v-text-field
                    :model-value="filters.search ?? ''"
                    label="Buscar"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 220px"
                    @update:model-value="(v) => applyFilters({ search: v || undefined })"
                />
                <v-select
                    :model-value="filters.type ?? null"
                    :items="types.map((t) => ({ title: typeLabels[t] ?? t, value: t }))"
                    label="Tipo"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 180px"
                    @update:model-value="(v) => applyFilters({ type: v || undefined })"
                />
            </v-card-text>
        </v-card>

        <v-card>
            <v-data-table
                :headers="[
                    { title: 'Código', key: 'code' },
                    { title: 'Nombre', key: 'name' },
                    { title: 'Tipo', key: 'type' },
                    { title: 'Monto default', key: 'default_amount' },
                    { title: 'Estado', key: 'is_active' },
                    { title: 'Acciones', key: 'actions', sortable: false },
                ]"
                :items="concepts.data"
                :items-per-page="-1"
                hide-default-footer
            >
                <template #item.type="{ item }">
                    <v-chip size="small" :color="item.type === 'income' ? 'success' : 'error'" variant="tonal">
                        {{ typeLabels[item.type] ?? item.type }}
                    </v-chip>
                </template>
                <template #item.default_amount="{ item }">
                    {{ item.default_amount != null ? `$${Number(item.default_amount).toFixed(2)}` : '—' }}
                </template>
                <template #item.is_active="{ item }">
                    <v-chip size="small" :color="item.is_active ? 'success' : 'default'" variant="tonal">
                        {{ item.is_active ? 'Activo' : 'Inactivo' }}
                    </v-chip>
                </template>
                <template #item.actions="{ item }">
                    <Link :href="route('finance.concepts.edit', item.id)" class="text-decoration-none">
                        <v-btn icon="mdi-pencil" size="small" variant="text" color="primary" />
                    </Link>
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
    </AppLayout>
</template>
