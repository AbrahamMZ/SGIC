<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface ProcessDetail {
    id: number;
    recovery_type: string;
    recovery_type_label?: string;
    status: string;
    status_label?: string;
    recovery_description?: string | null;
    scheduled_date?: string | null;
    recovery_score?: number | string | null;
    evaluation_comments?: string | null;
    final_compliance_percentage?: number | string | null;
    final_sacrament_eligible?: boolean | null;
    student?: { first_name: string; last_name: string; second_last_name?: string | null } | null;
    eligibility?: { id: number; overall_pct: number | string; threshold_status: string; sacrament_type: string } | null;
    parish?: { name: string } | null;
}

const props = defineProps<{
    process: ProcessDetail;
}>();

const form = useForm({
    recovery_score: 80,
    evaluation_comments: '',
    approved: true,
});

const canComplete = !['completed', 'approved', 'failed'].includes(props.process.status);

const submit = (): void => {
    form.post(route('recovery.complete', props.process.id));
};
</script>

<template>
    <AppLayout title="Detalle de recuperación">
        <div class="mb-6">
            <h1 class="text-h4 font-weight-bold text-primary mb-1">
                {{ process.recovery_type_label ?? process.recovery_type }}
            </h1>
            <p class="text-body-2 text-medium-emphasis mb-0">
                {{ process.student?.first_name }} {{ process.student?.last_name }}
                · {{ process.parish?.name }}
                · {{ process.status_label ?? process.status }}
            </p>
        </div>

        <v-row class="mb-4">
            <v-col cols="12" md="4">
                <v-card>
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis">Overall actual</div>
                        <div class="text-h5">
                            {{ process.eligibility ? Number(process.eligibility.overall_pct).toFixed(2) : '—' }}%
                        </div>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="4">
                <v-card>
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis">Puntaje recuperación</div>
                        <div class="text-h5">
                            {{ process.recovery_score != null ? Number(process.recovery_score).toFixed(2) : '—' }}
                        </div>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="4">
                <v-card>
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis">Elegible final</div>
                        <div class="text-h5">
                            {{ process.final_sacrament_eligible == null ? '—' : process.final_sacrament_eligible ? 'Sí' : 'No' }}
                        </div>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>

        <v-card v-if="process.recovery_description" class="mb-4">
            <v-card-title>Descripción</v-card-title>
            <v-card-text>{{ process.recovery_description }}</v-card-text>
        </v-card>

        <v-card v-if="canComplete" class="mb-4">
            <v-card-title>Completar / aprobar</v-card-title>
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-row>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model.number="form.recovery_score"
                                type="number"
                                label="Puntaje"
                                min="0"
                                max="100"
                                :error-messages="form.errors.recovery_score"
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-switch
                                v-model="form.approved"
                                label="Aprobar recuperación"
                                color="primary"
                            />
                        </v-col>
                        <v-col cols="12">
                            <v-textarea
                                v-model="form.evaluation_comments"
                                label="Comentarios"
                                rows="3"
                            />
                        </v-col>
                    </v-row>
                    <v-btn color="primary" type="submit" :loading="form.processing">
                        Guardar resultado
                    </v-btn>
                </v-form>
            </v-card-text>
        </v-card>

        <div class="d-flex ga-3">
            <Link :href="route('recovery.index')" class="text-decoration-none">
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
