<script setup lang="ts">
import { computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { ParishSummary, SchoolYear } from '@/types';

const props = defineProps<{
    schoolYear: SchoolYear;
    parishes: ParishSummary[];
}>();

const toDate = (value?: string | null): string => (value ? value.slice(0, 10) : '');
const toDateTime = (value?: string | null): string => (value ? value.slice(0, 16) : '');

const form = useForm({
    parish_id: props.schoolYear.parish_id,
    name: props.schoolYear.name,
    starts_on: toDate(props.schoolYear.starts_on),
    ends_on: toDate(props.schoolYear.ends_on),
    enrollment_opens_at: toDateTime(props.schoolYear.enrollment_opens_at),
    enrollment_closes_at: toDateTime(props.schoolYear.enrollment_closes_at),
    is_current: props.schoolYear.is_current,
    is_active: props.schoolYear.is_active,
});

const parishOptions = computed(() =>
    props.parishes.map((parish) => ({ title: parish.name, value: parish.id })),
);

const submit = (): void => {
    form.put(route('school-years.update', props.schoolYear.id));
};
</script>

<template>
    <AppLayout title="Editar año lectivo">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Editar año lectivo</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    {{ schoolYear.name }}
                </p>
            </div>
            <Link :href="route('school-years.show', schoolYear.id)" class="text-decoration-none">
                <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
            </Link>
        </div>

        <v-card max-width="800">
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-row>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.parish_id"
                                :items="parishOptions"
                                item-title="title"
                                item-value="value"
                                label="Parroquia"
                                :error-messages="form.errors.parish_id"
                                :disabled="parishes.length === 1"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.name"
                                label="Nombre"
                                :error-messages="form.errors.name"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.starts_on"
                                label="Inicio"
                                type="date"
                                :error-messages="form.errors.starts_on"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.ends_on"
                                label="Término"
                                type="date"
                                :error-messages="form.errors.ends_on"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.enrollment_opens_at"
                                label="Apertura de inscripción"
                                type="datetime-local"
                                :error-messages="form.errors.enrollment_opens_at"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.enrollment_closes_at"
                                label="Cierre de inscripción"
                                type="datetime-local"
                                :error-messages="form.errors.enrollment_closes_at"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-switch
                                v-model="form.is_current"
                                label="Marcar como año actual"
                                color="primary"
                                :error-messages="form.errors.is_current"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-switch
                                v-model="form.is_active"
                                label="Año lectivo activo"
                                color="primary"
                                :error-messages="form.errors.is_active"
                            />
                        </v-col>
                    </v-row>

                    <div class="d-flex justify-end ga-3 mt-2">
                        <Link :href="route('school-years.show', schoolYear.id)" class="text-decoration-none">
                            <v-btn variant="text">Cancelar</v-btn>
                        </Link>
                        <v-btn
                            type="submit"
                            color="primary"
                            :loading="form.processing"
                            prepend-icon="mdi-content-save"
                        >
                            Actualizar
                        </v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
