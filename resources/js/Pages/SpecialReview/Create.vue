<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface EligibilityOption {
    id: number;
    sacrament_type: string;
    overall_pct: number | string;
    student?: { first_name: string; last_name: string; second_last_name?: string | null } | null;
}

const props = defineProps<{
    eligibilities: EligibilityOption[];
    preselectedEligibilityId: number | null;
}>();

const form = useForm({
    sacrament_eligibility_id: props.preselectedEligibilityId,
    review_date: new Date().toISOString().slice(0, 10),
    review_comments: '',
});

const eligibilityItems = props.eligibilities.map((e) => ({
    title: [
        e.student ? [e.student.first_name, e.student.last_name].filter(Boolean).join(' ') : `#${e.id}`,
        e.sacrament_type,
        `${Number(e.overall_pct).toFixed(1)}%`,
    ].join(' · '),
    value: e.id,
}));

const submit = (): void => {
    form.post(route('special-review.store'));
};
</script>

<template>
    <AppLayout title="Nueva revisión especial">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Nueva revisión especial</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Solo para estudiantes en umbral revisión especial
                </p>
            </div>
            <Link :href="route('special-review.index')" class="text-decoration-none">
                <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
            </Link>
        </div>

        <v-card max-width="720">
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-row>
                        <v-col cols="12">
                            <v-select
                                v-model="form.sacrament_eligibility_id"
                                :items="eligibilityItems"
                                label="Elegibilidad"
                                :error-messages="form.errors.sacrament_eligibility_id"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.review_date"
                                type="date"
                                label="Fecha de revisión"
                            />
                        </v-col>
                        <v-col cols="12">
                            <v-textarea
                                v-model="form.review_comments"
                                label="Comentarios iniciales"
                                rows="3"
                            />
                        </v-col>
                    </v-row>
                    <div class="d-flex justify-end ga-3">
                        <Link :href="route('special-review.index')" class="text-decoration-none">
                            <v-btn variant="text">Cancelar</v-btn>
                        </Link>
                        <v-btn color="primary" type="submit" :loading="form.processing">Crear</v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
