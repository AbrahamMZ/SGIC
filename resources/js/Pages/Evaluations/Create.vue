<script setup lang="ts">
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { EvaluationCategory, ParishSummary } from '@/types';

interface StudentOption {
    id: number;
    first_name: string;
    last_name: string;
    second_last_name?: string | null;
    parish_id: number;
}

interface LevelOption {
    id: number;
    level_name: string;
    level_code: string;
    parish_id: number;
}

interface QualitativeOption {
    title: string;
    value: string;
    score: number;
}

const props = defineProps<{
    students: StudentOption[];
    academicLevels: LevelOption[];
    categories: EvaluationCategory[];
    weightSum: number;
    parishes: ParishSummary[];
    periods: string[];
    statuses: string[];
    defaultParishId: number | null;
    currentSchoolYear: string;
    qualitativeOptions: QualitativeOption[];
}>();

const form = useForm({
    parish_id: props.defaultParishId,
    student_id: null as number | null,
    academic_level_id: null as number | null,
    school_year: props.currentSchoolYear,
    period: 'parcial_1',
    status: 'draft',
    notes: '',
    scores: props.categories.map((category) => ({
        evaluation_category_id: category.id,
        score: 40,
        qualitative_label: 'needs_attention',
        observation: '',
    })),
});

const weightOk = computed(() => Math.abs(Number(props.weightSum) - 100) < 0.01);

const studentItems = computed(() =>
    props.students.map((s) => ({
        title: [s.first_name, s.last_name, s.second_last_name].filter(Boolean).join(' '),
        value: s.id,
    })),
);

const levelItems = computed(() =>
    props.academicLevels.map((l) => ({
        title: `${l.level_code} — ${l.level_name}`,
        value: l.id,
    })),
);

watch(
    () => props.categories,
    (categories) => {
        form.scores = categories.map((category) => ({
            evaluation_category_id: category.id,
            score: 40,
            qualitative_label: 'needs_attention',
            observation: '',
        }));
    },
);

const categoryName = (id: number): string =>
    props.categories.find((c) => c.id === id)?.name ?? `Categoría ${id}`;

const categoryWeight = (id: number): string => {
    const weight = props.categories.find((c) => c.id === id)?.weight ?? 0;

    return Number(weight).toFixed(2);
};

const applyLabel = (row: { score: number; qualitative_label: string }, code: string): void => {
    const option = props.qualitativeOptions.find((item) => item.value === code);
    row.qualitative_label = code;
    row.score = option?.score ?? row.score;
};

const submit = (): void => {
    form.post('/evaluations');
};
</script>

<template>
    <AppLayout title="Nueva evaluación">
        <div class="mb-6">
            <h1 class="text-h4 font-weight-bold text-primary mb-1">Nueva evaluación</h1>
            <p class="text-body-2 text-medium-emphasis mb-0">
                Captura scores por categoría. Pesos del set activo: {{ Number(weightSum).toFixed(2) }}.
            </p>
        </div>

        <v-alert
            :type="weightOk ? 'info' : 'warning'"
            variant="tonal"
            class="mb-4"
        >
            {{
                weightOk
                    ? 'Las categorías activas suman 100. Puedes guardar la evaluación.'
                    : 'Advertencia: las categorías activas no suman 100. El servidor rechazará el guardado.'
            }}
        </v-alert>

        <v-card>
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-row>
                        <v-col v-if="parishes.length > 1" cols="12" md="4">
                            <v-select
                                v-model="form.parish_id"
                                :items="parishes"
                                item-title="name"
                                item-value="id"
                                label="Parroquia"
                                :error-messages="form.errors.parish_id"
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-select
                                v-model="form.student_id"
                                :items="studentItems"
                                label="Estudiante"
                                :error-messages="form.errors.student_id"
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-select
                                v-model="form.academic_level_id"
                                :items="levelItems"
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
                        <v-col cols="12" md="3">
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
                            <v-textarea
                                v-model="form.notes"
                                label="Notas"
                                rows="2"
                                :error-messages="form.errors.notes"
                            />
                        </v-col>
                    </v-row>

                    <v-divider class="my-4" />
                    <div class="text-subtitle-1 font-weight-medium mb-3">Calificaciones por categoría</div>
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
                            <v-text-field
                                v-model="score.observation"
                                label="Observación"
                            />
                        </v-col>
                    </v-row>

                    <div class="d-flex ga-3 mt-4">
                        <v-btn color="primary" type="submit" :loading="form.processing">
                            Guardar evaluación
                        </v-btn>
                        <v-btn variant="text" href="/evaluations">Cancelar</v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
