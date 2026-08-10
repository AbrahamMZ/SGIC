<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Paginated } from '@/types';

interface ProcessRow {
    id: number;
    status: string;
    status_label?: string;
    final_decision?: string | null;
    decision_label?: string;
    review_date?: string | null;
    student?: { first_name: string; last_name: string; second_last_name?: string | null } | null;
    eligibility?: { sacrament_type: string; overall_pct: number | string } | null;
}

const props = defineProps<{
    processes: Paginated<ProcessRow>;
    filters: { status?: string | null };
    statuses: string[];
}>();

const statusLabels: Record<string, string> = {
    pending: 'Pendiente',
    completed: 'Completado',
};

const applyFilters = (overrides: Record<string, unknown> = {}): void => {
    router.get(
        '/special-review',
        { status: props.filters.status || undefined, ...overrides },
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
    <AppLayout title="Revisión especial">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Revisión especial</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Decisiones del párroco para rango 70–90%
                </p>
            </div>
            <Link :href="route('special-review.create')" class="text-decoration-none">
                <v-btn color="primary" prepend-icon="mdi-plus">Nueva revisión</v-btn>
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
                    { title: 'Estado', key: 'status' },
                    { title: 'Decisión', key: 'final_decision' },
                    { title: 'Fecha', key: 'review_date' },
                    { title: 'Acciones', key: 'actions', sortable: false },
                ]"
                :items="processes.data"
                :items-per-page="-1"
                hide-default-footer
            >
                <template #item.student="{ item }">
                    {{ studentName(item) }}
                </template>
                <template #item.status="{ item }">
                    {{ item.status_label ?? statusLabels[item.status] ?? item.status }}
                </template>
                <template #item.final_decision="{ item }">
                    {{ item.decision_label ?? item.final_decision ?? 'Pendiente' }}
                </template>
                <template #item.actions="{ item }">
                    <Link :href="route('special-review.show', item.id)" class="text-decoration-none">
                        <v-btn icon="mdi-eye" size="small" variant="text" color="primary" />
                    </Link>
                </template>
            </v-data-table>
        </v-card>
    </AppLayout>
</template>
