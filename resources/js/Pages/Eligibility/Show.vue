<script setup lang="ts">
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

defineProps<{
    eligibility: SacramentEligibilityRecord;
    breakdown: BreakdownRow[];
    attendanceNote: string;
}>();

const statusColors: Record<string, string> = {
    no_aprobado: 'error',
    recuperacion: 'warning',
    revision_especial: 'info',
    aprobado_automatico: 'success',
};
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
