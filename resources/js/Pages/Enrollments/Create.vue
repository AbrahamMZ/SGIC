<script setup lang="ts">
import { computed, watch } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { AcademicLevelSummary, ParishSummary, Student } from '@/types';

const props = defineProps<{
    students: Student[];
    academicLevels: AcademicLevelSummary[];
    parishes: ParishSummary[];
    defaultParishId: number | null;
    currentSchoolYear: string;
    statuses: string[];
}>();

const form = useForm({
    student_id: null as number | null,
    academic_level_id: null as number | null,
    parish_id: props.defaultParishId,
    enrollment_date: new Date().toISOString().slice(0, 10),
    school_year: props.currentSchoolYear,
    status: 'active',
    observation: '',
    is_active: true,
});

const studentOptions = computed(() =>
    props.students.map((s) => ({
        title: [s.first_name, s.last_name, s.second_last_name].filter(Boolean).join(' '),
        value: s.id,
        parish_id: s.parish_id,
    })),
);

const levelOptions = computed(() =>
    props.academicLevels.map((l) => ({
        title: `${l.level_code} — ${l.level_name}`,
        value: l.id,
    })),
);

const parishOptions = computed(() =>
    props.parishes.map((p) => ({ title: p.name, value: p.id })),
);

const statusLabels: Record<string, string> = {
    active: 'Activa',
    inactive: 'Inactiva',
    completed: 'Completada',
    cancelled: 'Cancelada',
};

const statusOptions = computed(() =>
    props.statuses.map((value) => ({ title: statusLabels[value] || value, value })),
);

watch(
    () => form.student_id,
    (studentId) => {
        if (!studentId || form.parish_id) {
            return;
        }

        const student = props.students.find((s) => s.id === studentId);
        if (student) {
            form.parish_id = student.parish_id;
        }
    },
);

const submit = (): void => {
    form.post(route('enrollments.store'));
};
</script>

<template>
    <AppLayout title="Nueva inscripción">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Nueva inscripción</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Inscribe a un estudiante en un nivel académico
                </p>
            </div>
            <Link :href="route('enrollments.index')" class="text-decoration-none">
                <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
            </Link>
        </div>

        <v-card max-width="800">
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-row>
                        <v-col cols="12">
                            <v-select
                                v-model="form.student_id"
                                :items="studentOptions"
                                item-title="title"
                                item-value="value"
                                label="Estudiante"
                                :error-messages="form.errors.student_id"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.academic_level_id"
                                :items="levelOptions"
                                item-title="title"
                                item-value="value"
                                label="Nivel académico"
                                :error-messages="form.errors.academic_level_id"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.parish_id"
                                :items="parishOptions"
                                item-title="title"
                                item-value="value"
                                label="Parroquia"
                                :error-messages="form.errors.parish_id"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.enrollment_date"
                                label="Fecha de inscripción"
                                type="date"
                                :error-messages="form.errors.enrollment_date"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.school_year"
                                label="Año lectivo"
                                :error-messages="form.errors.school_year"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.status"
                                :items="statusOptions"
                                item-title="title"
                                item-value="value"
                                label="Estado"
                                :error-messages="form.errors.status"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-switch
                                v-model="form.is_active"
                                label="Inscripción activa"
                                color="primary"
                                :error-messages="form.errors.is_active"
                            />
                        </v-col>
                        <v-col cols="12">
                            <v-textarea
                                v-model="form.observation"
                                label="Observación"
                                rows="3"
                                :error-messages="form.errors.observation"
                            />
                        </v-col>
                    </v-row>

                    <div class="d-flex justify-end ga-3 mt-2">
                        <Link :href="route('enrollments.index')" class="text-decoration-none">
                            <v-btn variant="text">Cancelar</v-btn>
                        </Link>
                        <v-btn
                            type="submit"
                            color="primary"
                            :loading="form.processing"
                            prepend-icon="mdi-content-save"
                        >
                            Guardar
                        </v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
