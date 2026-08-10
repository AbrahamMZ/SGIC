<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface ProcessDetail {
    id: number;
    status: string;
    status_label?: string;
    final_decision?: string | null;
    decision_label?: string;
    review_comments?: string | null;
    student?: { first_name: string; last_name: string } | null;
    eligibility?: { id: number; overall_pct: number | string; sacrament_type: string } | null;
    parish?: { name: string } | null;
}

const props = defineProps<{
    process: ProcessDetail;
    canDecide: boolean;
    decisions: string[];
    recommendations: string[];
}>();

const decisionLabels: Record<string, string> = {
    approved_for_sacrament: 'Aprobado para sacramento',
    not_approved: 'No aprobado',
};

const recommendationLabels: Record<string, string> = {
    approve: 'Aprobar',
    deny: 'Denegar',
    defer: 'Diferir',
};

const form = useForm({
    doctrinal_knowledge_score: 80,
    spiritual_maturity_score: 80,
    community_participation_score: 80,
    family_involvement_score: 80,
    review_recommendation: 'approve',
    review_comments: props.process.review_comments ?? '',
    final_decision: 'approved_for_sacrament',
});

const submitDecide = (): void => {
    form.post(route('special-review.decide', props.process.id));
};

const approve = (): void => {
    form.transform((data) => ({ ...data, final_decision: 'approved_for_sacrament' }))
        .post(route('special-review.approve', props.process.id));
};

const deny = (): void => {
    form.transform((data) => ({ ...data, final_decision: 'not_approved' }))
        .post(route('special-review.deny', props.process.id));
};
</script>

<template>
    <AppLayout title="Detalle revisión especial">
        <div class="mb-6">
            <h1 class="text-h4 font-weight-bold text-primary mb-1">Revisión especial</h1>
            <p class="text-body-2 text-medium-emphasis mb-0">
                {{ process.student?.first_name }} {{ process.student?.last_name }}
                · {{ process.parish?.name }}
                · {{ process.status_label ?? process.status }}
            </p>
        </div>

        <v-alert
            v-if="process.final_decision"
            class="mb-4"
            :type="process.final_decision === 'approved_for_sacrament' ? 'success' : 'error'"
            variant="tonal"
        >
            Decisión: {{ process.decision_label ?? decisionLabels[process.final_decision] }}
        </v-alert>

        <v-card v-if="canDecide && process.status === 'pending'" class="mb-4">
            <v-card-title>Decisión del párroco</v-card-title>
            <v-card-text>
                <v-form @submit.prevent="submitDecide">
                    <v-row>
                        <v-col cols="12" md="3">
                            <v-text-field
                                v-model.number="form.doctrinal_knowledge_score"
                                type="number"
                                label="Doctrina"
                                min="0"
                                max="100"
                            />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-text-field
                                v-model.number="form.spiritual_maturity_score"
                                type="number"
                                label="Madurez espiritual"
                                min="0"
                                max="100"
                            />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-text-field
                                v-model.number="form.community_participation_score"
                                type="number"
                                label="Participación"
                                min="0"
                                max="100"
                            />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-text-field
                                v-model.number="form.family_involvement_score"
                                type="number"
                                label="Familia"
                                min="0"
                                max="100"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.review_recommendation"
                                :items="recommendations.map((r) => ({ title: recommendationLabels[r] ?? r, value: r }))"
                                label="Recomendación"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.final_decision"
                                :items="decisions.map((d) => ({ title: decisionLabels[d] ?? d, value: d }))"
                                label="Decisión final"
                            />
                        </v-col>
                        <v-col cols="12">
                            <v-textarea v-model="form.review_comments" label="Comentarios" rows="3" />
                        </v-col>
                    </v-row>
                    <div class="d-flex flex-wrap ga-3">
                        <v-btn color="primary" type="submit" :loading="form.processing">Registrar decisión</v-btn>
                        <v-btn color="success" variant="tonal" :loading="form.processing" @click="approve">Aprobar</v-btn>
                        <v-btn color="error" variant="tonal" :loading="form.processing" @click="deny">Denegar</v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>

        <div class="d-flex ga-3">
            <Link :href="route('special-review.index')" class="text-decoration-none">
                <v-btn variant="text" prepend-icon="mdi-arrow-left">Volver</v-btn>
            </Link>
            <Link
                v-if="process.eligibility"
                :href="route('eligibility.show', process.eligibility.id)"
                class="text-decoration-none"
            >
                <v-btn variant="tonal">Ver elegibilidad</v-btn>
            </Link>
        </div>
    </AppLayout>
</template>
