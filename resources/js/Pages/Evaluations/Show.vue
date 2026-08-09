<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Evaluation } from '@/types';

defineProps<{
    evaluation: Evaluation;
    weightedAverage: number | null;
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
</script>

<template>
    <AppLayout title="Detalle de evaluación">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Evaluación</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    {{ evaluation.student?.first_name }} {{ evaluation.student?.last_name }}
                    · {{ evaluation.academic_level?.level_name }}
                </p>
            </div>
            <v-btn color="primary" variant="tonal" :href="`/evaluations/${evaluation.id}/edit`">
                Editar
            </v-btn>
        </div>

        <v-row>
            <v-col cols="12" md="4">
                <v-card class="mb-4">
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis mb-1">Promedio ponderado</div>
                        <div class="text-h3 font-weight-bold text-primary">
                            {{ weightedAverage != null ? Number(weightedAverage).toFixed(2) : '—' }}
                        </div>
                    </v-card-text>
                </v-card>
                <v-card>
                    <v-list density="comfortable">
                        <v-list-item title="Año lectivo" :subtitle="evaluation.school_year" />
                        <v-list-item
                            title="Periodo"
                            :subtitle="periodLabels[evaluation.period] ?? evaluation.period"
                        />
                        <v-list-item title="Estado">
                            <template #subtitle>
                                <v-chip
                                    size="small"
                                    variant="tonal"
                                    :color="evaluation.status === 'closed' ? 'success' : 'warning'"
                                >
                                    {{ statusLabels[evaluation.status] ?? evaluation.status }}
                                </v-chip>
                            </template>
                        </v-list-item>
                        <v-list-item
                            title="Parroquia"
                            :subtitle="evaluation.parish?.name ?? '—'"
                        />
                        <v-list-item
                            v-if="evaluation.notes"
                            title="Notas"
                            :subtitle="evaluation.notes"
                        />
                    </v-list>
                </v-card>
            </v-col>
            <v-col cols="12" md="8">
                <v-card>
                    <v-card-title>Calificaciones</v-card-title>
                    <v-data-table
                        :headers="[
                            { title: 'Categoría', key: 'category' },
                            { title: 'Peso', key: 'weight' },
                            { title: 'Score', key: 'score' },
                            { title: 'Observación', key: 'observation' },
                        ]"
                        :items="evaluation.scores ?? []"
                        :items-per-page="-1"
                        hide-default-footer
                    >
                        <template #item.category="{ item }">
                            {{ item.category?.name ?? '—' }}
                        </template>
                        <template #item.weight="{ item }">
                            {{ Number(item.category?.weight ?? 0).toFixed(2) }}%
                        </template>
                        <template #item.score="{ item }">
                            {{ Number(item.score).toFixed(2) }}
                        </template>
                    </v-data-table>
                </v-card>
            </v-col>
        </v-row>
    </AppLayout>
</template>
