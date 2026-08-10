<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Paginated } from '@/types';

interface ProcessRow {
    id: number;
    recovery_type: string;
    recovery_type_label?: string;
    status: string;
    status_label?: string;
    scheduled_date?: string | null;
    student?: {
        first_name: string;
        last_name: string;
        second_last_name?: string | null;
    } | null;
    eligibility?: {
        sacrament_type: string;
        overall_pct: number | string;
    } | null;
}

const props = defineProps<{
    processes: Paginated<ProcessRow>;
    filters: { status?: string | null };
    statuses: string[];
    types: string[];
}>();

const statusLabels: Record<string, string> = {
    pending: 'Pendiente',
    in_progress: 'En progreso',
    completed: 'Completado',
    failed: 'Fallido',
    approved: 'Aprobado',
};

const applyFilters = (overrides: Record<string, unknown> = {}): void => {
    router.get(
        '/recovery',
        {
            status: props.filters.status || undefined,
            ...overrides,
        },
        { preserveState: true, replace: true },
    );
};

const studentName = (row: ProcessRow): string => {
    const s = row.student;
    if (!s) {
        return '—';
    }

    return [s.first_name, s.last_name, s.second_last_name].filter(Boolean).join(' ');
};
</script>

<template>
    <AppLayout title="Recuperación">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Recuperación</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Procesos para elegibilidad en rango 50–70%
                </p>
            </div>
            <Link :href="route('recovery.create')" class="text-decoration-none">
                <v-btn color="primary" prepend-icon="mdi-plus">Nuevo proceso</v-btn>
            </Link>
        </div>

        <v-card class="mb-4">
            <v-card-text>
                <v-select
                    :model-value="filters.status ?? null"
                    :items="statuses.map((s) => ({ title: statusLabels[s] ?? s, value: s }))"
                    label="Estado"
                    density="compact"
                    clearable
                    hide-details
                    style="max-width: 240px"
                    @update:model-value="(v) => applyFilters({ status: v || undefined })"
                />
            </v-card-text>
        </v-card>

        <v-card>
            <v-data-table
                :headers="[
                    { title: 'Estudiante', key: 'student' },
                    { title: 'Tipo', key: 'recovery_type' },
                    { title: 'Estado', key: 'status' },
                    { title: 'Fecha', key: 'scheduled_date' },
                    { title: 'Acciones', key: 'actions', sortable: false },
                ]"
                :items="processes.data"
                :items-per-page="-1"
                hide-default-footer
            >
                <template #item.student="{ item }">
                    {{ studentName(item) }}
                </template>
                <template #item.recovery_type="{ item }">
                    {{ item.recovery_type_label ?? item.recovery_type }}
                </template>
                <template #item.status="{ item }">
                    {{ item.status_label ?? statusLabels[item.status] ?? item.status }}
                </template>
                <template #item.actions="{ item }">
                    <Link :href="route('recovery.show', item.id)" class="text-decoration-none">
                        <v-btn icon="mdi-eye" size="small" variant="text" color="primary" />
                    </Link>
                </template>
            </v-data-table>
        </v-card>
    </AppLayout>
</template>
