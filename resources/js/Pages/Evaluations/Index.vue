<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Evaluation, Paginated, ParishSummary } from '@/types';

const props = defineProps<{
    evaluations: Paginated<Evaluation>;
    filters: {
        search?: string | null;
        parish_id?: number | string | null;
        school_year?: string | null;
        period?: string | null;
        status?: string | null;
    };
    parishes: ParishSummary[];
    periods: string[];
    statuses: string[];
}>();

const periodLabels: Record<string, string> = {
    parcial_1: 'Parcial 1',
    parcial_2: 'Parcial 2',
    final: 'Final',
};

const statusLabels: Record<string, string> = {
    draft: 'Borrador',
    closed: 'Cerrada',
};

const applyFilters = (overrides: Record<string, unknown> = {}): void => {
    router.get(
        '/evaluations',
        {
            search: props.filters.search || undefined,
            parish_id: props.filters.parish_id || undefined,
            school_year: props.filters.school_year || undefined,
            period: props.filters.period || undefined,
            status: props.filters.status || undefined,
            ...overrides,
        },
        { preserveState: true, replace: true },
    );
};

const studentName = (evaluation: Evaluation): string => {
    const s = evaluation.student;
    if (!s) {
        return '—';
    }

    return [s.first_name, s.last_name, s.second_last_name].filter(Boolean).join(' ');
};
</script>

<template>
    <AppLayout title="Evaluaciones">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Evaluaciones</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Captura de calificaciones por categoría y periodo.
                </p>
            </div>
            <v-btn color="primary" prepend-icon="mdi-plus" href="/evaluations/create">
                Nueva evaluación
            </v-btn>
        </div>

        <v-card class="mb-4">
            <v-card-text class="d-flex flex-wrap ga-3">
                <v-text-field
                    :model-value="filters.search ?? ''"
                    label="Buscar estudiante"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 220px"
                    @update:model-value="(v) => applyFilters({ search: v || undefined })"
                />
                <v-text-field
                    :model-value="filters.school_year ?? ''"
                    label="Año lectivo"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 160px"
                    @update:model-value="(v) => applyFilters({ school_year: v || undefined })"
                />
                <v-select
                    :model-value="filters.period ?? null"
                    :items="periods.map((p) => ({ title: periodLabels[p] ?? p, value: p }))"
                    label="Periodo"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 160px"
                    @update:model-value="(v) => applyFilters({ period: v || undefined })"
                />
                <v-select
                    :model-value="filters.status ?? null"
                    :items="statuses.map((s) => ({ title: statusLabels[s] ?? s, value: s }))"
                    label="Estado"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 160px"
                    @update:model-value="(v) => applyFilters({ status: v || undefined })"
                />
                <v-select
                    v-if="parishes.length"
                    :model-value="filters.parish_id ?? null"
                    :items="parishes"
                    item-title="name"
                    item-value="id"
                    label="Parroquia"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 220px"
                    @update:model-value="(v) => applyFilters({ parish_id: v || undefined })"
                />
            </v-card-text>
        </v-card>

        <v-card>
            <v-data-table
                :headers="[
                    { title: 'Estudiante', key: 'student' },
                    { title: 'Nivel', key: 'level' },
                    { title: 'Año', key: 'school_year' },
                    { title: 'Periodo', key: 'period' },
                    { title: 'Estado', key: 'status' },
                    { title: 'Promedio', key: 'average' },
                    { title: 'Acciones', key: 'actions', sortable: false },
                ]"
                :items="evaluations.data"
                :items-per-page="-1"
                hide-default-footer
            >
                <template #item.student="{ item }">
                    {{ studentName(item) }}
                </template>
                <template #item.level="{ item }">
                    {{ item.academic_level?.level_name ?? '—' }}
                </template>
                <template #item.period="{ item }">
                    {{ periodLabels[item.period] ?? item.period }}
                </template>
                <template #item.status="{ item }">
                    <v-chip
                        size="small"
                        variant="tonal"
                        :color="item.status === 'closed' ? 'success' : 'warning'"
                    >
                        {{ statusLabels[item.status] ?? item.status }}
                    </v-chip>
                </template>
                <template #item.average="{ item }">
                    {{ item.weighted_average != null ? Number(item.weighted_average).toFixed(2) : '—' }}
                </template>
                <template #item.actions="{ item }">
                    <div class="d-flex ga-1">
                        <v-btn
                            icon="mdi-eye"
                            size="small"
                            variant="text"
                            color="primary"
                            :href="`/evaluations/${item.id}`"
                        />
                        <v-btn
                            icon="mdi-pencil"
                            size="small"
                            variant="text"
                            :href="`/evaluations/${item.id}/edit`"
                        />
                    </div>
                </template>
            </v-data-table>
        </v-card>
    </AppLayout>
</template>
