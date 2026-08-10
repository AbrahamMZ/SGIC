<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { SacramentEligibilityRecord } from '@/types';

interface BreakdownScore {
    category: string | null | undefined;
    weight: number | string | null | undefined;
    score: number | string;
    observation?: string | null;
}

interface BreakdownRow {
    id: number;
    period: string;
    period_label: string;
    school_year: string;
    status: string;
    academic_level: string | null | undefined;
    weighted_average: number | null;
    scores: BreakdownScore[];
}

interface AttendanceCategory {
    weight: number;
    events: number;
    attended: number;
    pct: number | null;
}

const props = defineProps<{
    eligibility: SacramentEligibilityRecord;
    breakdown: BreakdownRow[];
    attendanceBreakdown: {
        attendance_pct: number;
        categories: Record<string, AttendanceCategory>;
    };
    attendanceNote: string;
    mix: { attendance_weight: number; evaluation_weight: number };
    recovery: { id: number; status: string; status_label?: string } | null;
    specialReview: { id: number; status: string; status_label?: string } | null;
}>();

const statusColors: Record<string, string> = {
    no_aprobado: 'error',
    recuperacion: 'warning',
    revision_especial: 'info',
    aprobado_automatico: 'success',
};

const categoryLabels: Record<string, string> = {
    class: 'Clase',
    mass_ordinary: 'Misa ordinaria',
    mass_precept: 'Misa de precepto',
    mass_festivity: 'Misa de festividad',
    holy_hour: 'Hora santa',
    retreat: 'Retiro',
};

const categoryRows = Object.entries(props.attendanceBreakdown.categories).map(([key, row]) => ({
    key,
    label: categoryLabels[key] ?? key,
    ...row,
}));
</script>

<template>
    <AppLayout title="Detalle de elegibilidad">
        <div class="mb-6">
            <h1 class="text-h4 font-weight-bold text-primary mb-1">
                {{ eligibility.sacrament_type_label ?? eligibility.sacrament_type }}
            </h1>
            <p class="text-body-2 text-medium-emphasis mb-0">
                {{ eligibility.student?.first_name }} {{ eligibility.student?.last_name }}
                · {{ eligibility.parish?.name }}
            </p>
        </div>

        <v-row class="mb-4">
            <v-col cols="12" sm="6" md="3">
                <v-card>
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis">Evaluación %</div>
                        <div class="text-h4 font-weight-bold">
                            {{ Number(eligibility.evaluation_pct).toFixed(2) }}
                        </div>
                        <div class="text-caption">Peso {{ mix.evaluation_weight * 100 }}%</div>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" sm="6" md="3">
                <v-card>
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis">Asistencia %</div>
                        <div class="text-h4 font-weight-bold">
                            {{
                                eligibility.attendance_pct != null
                                    ? Number(eligibility.attendance_pct).toFixed(2)
                                    : '—'
                            }}
                        </div>
                        <div class="text-caption">Peso {{ mix.attendance_weight * 100 }}%</div>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" sm="6" md="3">
                <v-card>
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis">Overall %</div>
                        <div class="text-h4 font-weight-bold text-primary">
                            {{ Number(eligibility.overall_pct).toFixed(2) }}
                        </div>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" sm="6" md="3">
                <v-card>
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis mb-2">Estado</div>
                        <v-chip
                            variant="tonal"
                            :color="statusColors[eligibility.threshold_status] ?? 'secondary'"
                        >
                            {{ eligibility.threshold_status_label ?? eligibility.threshold_status }}
                        </v-chip>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>

        <v-alert type="info" variant="tonal" class="mb-4">
            {{ attendanceNote }}
        </v-alert>

        <div class="d-flex flex-wrap ga-3 mb-4">
            <Link
                v-if="eligibility.threshold_status === 'recuperacion'"
                :href="route('recovery.create', { eligibility_id: eligibility.id })"
                class="text-decoration-none"
            >
                <v-btn color="warning" variant="tonal">Crear recuperación</v-btn>
            </Link>
            <Link
                v-if="eligibility.threshold_status === 'revision_especial'"
                :href="route('special-review.create', { eligibility_id: eligibility.id })"
                class="text-decoration-none"
            >
                <v-btn color="info" variant="tonal">Crear revisión especial</v-btn>
            </Link>
            <Link v-if="recovery" :href="route('recovery.show', recovery.id)" class="text-decoration-none">
                <v-btn variant="text">Recuperación: {{ recovery.status_label ?? recovery.status }}</v-btn>
            </Link>
            <Link
                v-if="specialReview"
                :href="route('special-review.show', specialReview.id)"
                class="text-decoration-none"
            >
                <v-btn variant="text">Revisión: {{ specialReview.status_label ?? specialReview.status }}</v-btn>
            </Link>
        </div>

        <v-card class="mb-4">
            <v-card-title>Desglose de asistencia</v-card-title>
            <v-data-table
                :headers="[
                    { title: 'Categoría', key: 'label' },
                    { title: 'Peso', key: 'weight' },
                    { title: 'Eventos', key: 'events' },
                    { title: 'Asistidos', key: 'attended' },
                    { title: '%', key: 'pct' },
                ]"
                :items="categoryRows"
                :items-per-page="-1"
                hide-default-footer
            >
                <template #item.weight="{ item }">
                    {{ Number(item.weight).toFixed(0) }}%
                </template>
                <template #item.pct="{ item }">
                    {{ item.pct != null ? Number(item.pct).toFixed(2) : 'N/A' }}
                </template>
            </v-data-table>
        </v-card>

        <v-card
            v-for="row in breakdown"
            :key="row.id"
            class="mb-4"
        >
            <v-card-title class="d-flex flex-wrap justify-space-between ga-2">
                <span>
                    {{ row.academic_level }} · {{ row.period_label }} · {{ row.school_year }}
                </span>
                <v-chip size="small" variant="tonal" color="primary">
                    Promedio {{ row.weighted_average != null ? Number(row.weighted_average).toFixed(2) : '—' }}
                </v-chip>
            </v-card-title>
            <v-data-table
                :headers="[
                    { title: 'Categoría', key: 'category' },
                    { title: 'Peso', key: 'weight' },
                    { title: 'Score', key: 'score' },
                    { title: 'Observación', key: 'observation' },
                ]"
                :items="row.scores"
                :items-per-page="-1"
                hide-default-footer
            >
                <template #item.weight="{ item }">
                    {{ Number(item.weight ?? 0).toFixed(2) }}%
                </template>
                <template #item.score="{ item }">
                    {{ Number(item.score).toFixed(2) }}
                </template>
            </v-data-table>
        </v-card>

        <v-btn variant="text" href="/eligibility" prepend-icon="mdi-arrow-left">
            Volver al listado
        </v-btn>
    </AppLayout>
</template>
