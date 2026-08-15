<script setup lang="ts">
import { computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Evaluation, EvaluationCategory } from '@/types';

interface LevelOption {
    id: number;
    level_name: string;
    level_code: string;
}

interface QualitativeOption {
    title: string;
    value: string;
    score: number;
}

const props = defineProps<{
    evaluation: Evaluation;
    academicLevels: LevelOption[];
    categories: EvaluationCategory[];
    weightSum: number;
    periods: string[];
    statuses: string[];
    qualitativeOptions: QualitativeOption[];
}>();

const inferLabel = (score: number): string => {
    if (score <= 50) {
        return 'needs_attention';
    }
    if (score <= 70) {
        return 'regular';
    }
    if (score <= 85) {
        return 'good';
    }

    return 'excellent';
};

const initialScores = props.categories.map((category) => {
    const existing = props.evaluation.scores?.find(
        (s) => s.evaluation_category_id === category.id,
    );
    const numericScore = existing ? Number(existing.score) : 40;

    return {
        evaluation_category_id: category.id,
        score: numericScore,
        qualitative_label: existing?.qualitative_label ?? inferLabel(numericScore),
        observation: existing?.observation ?? '',
    };
});

const form = useForm({
    academic_level_id: props.evaluation.academic_level_id,
    school_year: props.evaluation.school_year,
    period: props.evaluation.period,
    status: props.evaluation.status,
    notes: props.evaluation.notes ?? '',
    scores: initialScores,
});

const weightOk = computed(() => Math.abs(Number(props.weightSum) - 100) < 0.01);

const categoryName = (id: number): string =>
    props.categories.find((c) => c.id === id)?.name ?? `Categoría ${id}`;

const categoryWeight = (id: number): string =>
    Number(props.categories.find((c) => c.id === id)?.weight ?? 0).toFixed(2);

const applyLabel = (row: { score: number; qualitative_label: string }, code: string): void => {
    const option = props.qualitativeOptions.find((item) => item.value === code);
    row.qualitative_label = code;
    row.score = option?.score ?? row.score;
};

const submit = (): void => {
    form.put(`/evaluations/${props.evaluation.id}`);
};
</script>

<template>
    <AppLayout title="Editar evaluación">
        <div class="mb-6">
            <h1 class="text-h4 font-weight-bold text-primary mb-1">Editar evaluación</h1>
            <p class="text-body-2 text-medium-emphasis mb-0">
                {{ evaluation.student?.first_name }} {{ evaluation.student?.last_name }}
            </p>
        </div>

        <v-alert :type="weightOk ? 'info' : 'warning'" variant="tonal" class="mb-4">
            Suma de pesos activos: {{ Number(weightSum).toFixed(2) }}.
        </v-alert>

        <v-card>
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-row>
                        <v-col cols="12" md="4">
                            <v-select
                                v-model="form.academic_level_id"
                                :items="academicLevels.map((l) => ({ title: l.level_name, value: l.id }))"
                                label="Nivel académico"
                                :error-messages="form.errors.academic_level_id"
                            />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-text-field
                                v-model="form.school_year"
                                label="Año lectivo"
                                :error-messages="form.errors.school_year"
                            />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-select
                                v-model="form.period"
                                :items="[
                                    { title: 'Parcial 1', value: 'parcial_1' },
                                    { title: 'Parcial 2', value: 'parcial_2' },
                                    { title: 'Final', value: 'final' },
                                ]"
                                label="Periodo"
                                :error-messages="form.errors.period"
                            />
                        </v-col>
                        <v-col cols="12" md="2">
                            <v-select
                                v-model="form.status"
                                :items="[
                                    { title: 'Borrador', value: 'draft' },
                                    { title: 'Cerrada', value: 'closed' },
                                ]"
                                label="Estado"
                                :error-messages="form.errors.status"
                            />
                        </v-col>
                        <v-col cols="12">
                            <v-textarea v-model="form.notes" label="Notas" rows="2" />
                        </v-col>
                    </v-row>

                    <v-divider class="my-4" />
                    <div v-if="form.errors.scores" class="text-error text-body-2 mb-3">
                        {{ form.errors.scores }}
                    </div>

                    <v-row v-for="(score, index) in form.scores" :key="score.evaluation_category_id">
                        <v-col cols="12" md="4" class="d-flex align-center">
                            <div>
                                <div class="font-weight-medium">{{ categoryName(score.evaluation_category_id) }}</div>
                                <div class="text-caption text-medium-emphasis">
                                    Peso {{ categoryWeight(score.evaluation_category_id) }}%
                                </div>
                            </div>
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-select
                                :model-value="score.qualitative_label"
                                :items="qualitativeOptions"
                                item-title="title"
                                item-value="value"
                                label="Escala cualitativa"
                                :error-messages="form.errors[`scores.${index}.score`]"
                                @update:model-value="(code: string) => applyLabel(score, code)"
                            />
                        </v-col>
                        <v-col cols="12" md="5">
                            <v-text-field v-model="score.observation" label="Observación" />
                        </v-col>
                    </v-row>

                    <div class="d-flex ga-3 mt-4">
                        <v-btn color="primary" type="submit" :loading="form.processing">
                            Guardar cambios
                        </v-btn>
                        <v-btn variant="text" :href="`/evaluations/${evaluation.id}`">Cancelar</v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
