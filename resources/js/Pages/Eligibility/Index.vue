<script setup lang="ts">
import { useForm, router, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Paginated, ParishSummary, SacramentEligibilityRecord } from '@/types';

interface StudentOption {
    id: number;
    first_name: string;
    last_name: string;
    second_last_name?: string | null;
}

interface LevelOption {
    id: number;
    level_name: string;
    level_code: string;
}

const props = defineProps<{
    eligibilities: Paginated<SacramentEligibilityRecord>;
    filters: {
        search?: string | null;
        parish_id?: number | string | null;
        sacrament_type?: string | null;
        threshold_status?: string | null;
    };
    parishes: ParishSummary[];
    sacramentTypes: string[];
    thresholdStatuses: string[];
    students: StudentOption[];
    academicLevels: LevelOption[];
    currentSchoolYear: string;
}>();

const statusLabels: Record<string, string> = {
    no_aprobado: 'No aprobado',
    recuperacion: 'Recuperación',
    revision_especial: 'Revisión especial',
    aprobado_automatico: 'Aprobado automático',
};

const statusColors: Record<string, string> = {
    no_aprobado: 'error',
    recuperacion: 'warning',
    revision_especial: 'info',
    aprobado_automatico: 'success',
};

const sacramentLabels: Record<string, string> = {
    primera_comunion: 'Primera Comunión',
    confirmacion: 'Confirmación',
};

const recomputeForm = useForm({
    student_id: null as number | null,
    sacrament_type: 'primera_comunion',
    academic_level_id: null as number | null,
    school_year: props.currentSchoolYear,
    review_notes: '',
});

const applyFilters = (overrides: Record<string, unknown> = {}): void => {
    router.get(
        '/eligibility',
        {
            search: props.filters.search || undefined,
            parish_id: props.filters.parish_id || undefined,
            sacrament_type: props.filters.sacrament_type || undefined,
            threshold_status: props.filters.threshold_status || undefined,
            ...overrides,
        },
        { preserveState: true, replace: true },
    );
};

const studentName = (record: SacramentEligibilityRecord): string => {
    const s = record.student;
    if (!s) {
        return '—';
    }

    return [s.first_name, s.last_name, s.second_last_name].filter(Boolean).join(' ');
};

const submitRecompute = (): void => {
    recomputeForm.post('/eligibility/recompute');
};
</script>

<template>
    <AppLayout title="Elegibilidad sacramental">
        <div class="mb-6">
            <h1 class="text-h4 font-weight-bold text-primary mb-1">Elegibilidad</h1>
            <p class="text-body-2 text-medium-emphasis mb-0">
                Mix fijo 50% asistencia / 50% evaluación · Umbrales: &lt;50 no aprobado · 50–69.99 recuperación · 70–89.99 revisión especial · ≥90 aprobado.
            </p>
        </div>

        <v-card class="mb-4">
            <v-card-title>Recalcular elegibilidad</v-card-title>
            <v-card-text>
                <v-form @submit.prevent="submitRecompute">
                    <v-row>
                        <v-col cols="12" md="4">
                            <v-select
                                v-model="recomputeForm.student_id"
                                :items="students.map((s) => ({
                                    title: [s.first_name, s.last_name, s.second_last_name].filter(Boolean).join(' '),
                                    value: s.id,
                                }))"
                                label="Estudiante"
                                :error-messages="recomputeForm.errors.student_id"
                            />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-select
                                v-model="recomputeForm.sacrament_type"
                                :items="sacramentTypes.map((t) => ({ title: sacramentLabels[t] ?? t, value: t }))"
                                label="Sacramento"
                                :error-messages="recomputeForm.errors.sacrament_type"
                            />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-select
                                v-model="recomputeForm.academic_level_id"
                                :items="academicLevels.map((l) => ({ title: l.level_name, value: l.id }))"
                                label="Nivel (opcional)"
                                clearable
                            />
                        </v-col>
                        <v-col cols="12" md="2">
                            <v-text-field
                                v-model="recomputeForm.school_year"
                                label="Año lectivo"
                            />
                        </v-col>
                    </v-row>
                    <v-btn color="primary" type="submit" :loading="recomputeForm.processing">
                        Recalcular
                    </v-btn>
                </v-form>
            </v-card-text>
        </v-card>

        <v-card class="mb-4">
            <v-card-text class="d-flex flex-wrap ga-3">
                <v-text-field
                    :model-value="filters.search ?? ''"
                    label="Buscar"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 200px"
                    @update:model-value="(v) => applyFilters({ search: v || undefined })"
                />
                <v-select
                    :model-value="filters.sacrament_type ?? null"
                    :items="sacramentTypes.map((t) => ({ title: sacramentLabels[t] ?? t, value: t }))"
                    label="Sacramento"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 200px"
                    @update:model-value="(v) => applyFilters({ sacrament_type: v || undefined })"
                />
                <v-select
                    :model-value="filters.threshold_status ?? null"
                    :items="thresholdStatuses.map((s) => ({ title: statusLabels[s] ?? s, value: s }))"
                    label="Umbral"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 220px"
                    @update:model-value="(v) => applyFilters({ threshold_status: v || undefined })"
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
                    { title: 'Sacramento', key: 'sacrament_type' },
                    { title: 'Asist %', key: 'attendance_pct' },
                    { title: 'Eval %', key: 'evaluation_pct' },
                    { title: 'Overall %', key: 'overall_pct' },
                    { title: 'Estado', key: 'threshold_status' },
                    { title: 'Acciones', key: 'actions', sortable: false },
                ]"
                :items="eligibilities.data"
                :items-per-page="-1"
                hide-default-footer
            >
                <template #item.student="{ item }">
                    {{ studentName(item) }}
                </template>
                <template #item.sacrament_type="{ item }">
                    {{ sacramentLabels[item.sacrament_type] ?? item.sacrament_type }}
                </template>
                <template #item.attendance_pct="{ item }">
                    {{ item.attendance_pct != null ? Number(item.attendance_pct).toFixed(2) : '—' }}
                </template>
                <template #item.evaluation_pct="{ item }">
                    {{ Number(item.evaluation_pct).toFixed(2) }}
                </template>
                <template #item.overall_pct="{ item }">
                    {{ Number(item.overall_pct).toFixed(2) }}
                </template>
                <template #item.threshold_status="{ item }">
                    <v-chip
                        size="small"
                        variant="tonal"
                        :color="statusColors[item.threshold_status] ?? 'secondary'"
                    >
                        {{ statusLabels[item.threshold_status] ?? item.threshold_status }}
                    </v-chip>
                </template>
                <template #item.actions="{ item }">
                    <Link :href="`/eligibility/${item.id}`" class="text-decoration-none">
                        <v-btn
                            icon="mdi-eye"
                            size="small"
                            variant="text"
                            color="primary"
                        />
                    </Link>
                </template>
            </v-data-table>
        </v-card>
    </AppLayout>
</template>
