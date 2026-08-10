<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface EligibilityOption {
    id: number;
    sacrament_type: string;
    overall_pct: number | string;
    student?: {
        first_name: string;
        last_name: string;
        second_last_name?: string | null;
    } | null;
}

const props = defineProps<{
    eligibilities: EligibilityOption[];
    types: string[];
    catequistas: Array<{ id: number; name: string; last_name: string }>;
    preselectedEligibilityId: number | null;
}>();

const typeLabels: Record<string, string> = {
    extraordinary_exam: 'Examen extraordinario',
    makeup_activities: 'Actividades de recuperación',
    retreat_makeup: 'Retiro de recuperación',
    service_project: 'Proyecto de servicio',
};

const form = useForm({
    sacrament_eligibility_id: props.preselectedEligibilityId,
    recovery_type: 'makeup_activities',
    recovery_description: '',
    scheduled_date: '',
    assigned_to: null as number | null,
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
    form.post(route('recovery.store'));
};
</script>

<template>
    <AppLayout title="Nueva recuperación">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Nueva recuperación</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Solo para estudiantes en umbral recuperación
                </p>
            </div>
            <Link :href="route('recovery.index')" class="text-decoration-none">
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
                            <v-select
                                v-model="form.recovery_type"
                                :items="types.map((t) => ({ title: typeLabels[t] ?? t, value: t }))"
                                label="Tipo"
                                :error-messages="form.errors.recovery_type"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.scheduled_date"
                                type="date"
                                label="Fecha programada"
                                :error-messages="form.errors.scheduled_date"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.assigned_to"
                                :items="catequistas.map((c) => ({ title: `${c.name} ${c.last_name}`, value: c.id }))"
                                label="Asignado a"
                                clearable
                                :error-messages="form.errors.assigned_to"
                            />
                        </v-col>
                        <v-col cols="12">
                            <v-textarea
                                v-model="form.recovery_description"
                                label="Descripción"
                                rows="3"
                                :error-messages="form.errors.recovery_description"
                            />
                        </v-col>
                    </v-row>
                    <div class="d-flex justify-end ga-3">
                        <Link :href="route('recovery.index')" class="text-decoration-none">
                            <v-btn variant="text">Cancelar</v-btn>
                        </Link>
                        <v-btn color="primary" type="submit" :loading="form.processing">Crear</v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
