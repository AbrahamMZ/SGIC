<script setup lang="ts">
import { computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { AcademicLevelSummary, ParishSummary, SchoolYear } from '@/types';

interface CatechistOption {
    id: number;
    name: string;
    last_name: string;
}

const props = defineProps<{
    parishes: ParishSummary[];
    schoolYears: SchoolYear[];
    academicLevels: AcademicLevelSummary[];
    catechists: CatechistOption[];
    defaultParishId: number | null;
    currentSchoolYearId: number | null;
}>();

const form = useForm({
    parish_id: props.defaultParishId,
    school_year_id: props.currentSchoolYearId,
    academic_level_id: null as number | null,
    name: '',
    max_capacity: 25,
    titular_user_id: null as number | null,
    is_active: true,
});

const parishOptions = computed(() => props.parishes.map((p) => ({ title: p.name, value: p.id })));
const yearOptions = computed(() => props.schoolYears.map((y) => ({ title: y.name, value: y.id })));
const levelOptions = computed(() =>
    props.academicLevels.map((l) => ({ title: `${l.level_code} — ${l.level_name}`, value: l.id })),
);
const catechistOptions = computed(() =>
    props.catechists.map((c) => ({ title: `${c.name} ${c.last_name}`, value: c.id })),
);

const submit = (): void => {
    form.post(route('groups.store'));
};
</script>

<template>
    <AppLayout title="Nuevo grupo">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Nuevo grupo</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">Requiere catequista titular y cupo máximo</p>
            </div>
            <Link :href="route('groups.index')" class="text-decoration-none">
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
                            <v-select
                                v-model="form.school_year_id"
                                :items="yearOptions"
                                item-title="title"
                                item-value="value"
                                label="Año lectivo"
                                :error-messages="form.errors.school_year_id"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.academic_level_id"
                                :items="levelOptions"
                                item-title="title"
                                item-value="value"
                                label="Nivel"
                                :error-messages="form.errors.academic_level_id"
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
                                v-model.number="form.max_capacity"
                                label="Cupo máximo"
                                type="number"
                                min="1"
                                :error-messages="form.errors.max_capacity"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.titular_user_id"
                                :items="catechistOptions"
                                item-title="title"
                                item-value="value"
                                label="Catequista titular"
                                :error-messages="form.errors.titular_user_id"
                                required
                            />
                        </v-col>
                    </v-row>
                    <div class="d-flex justify-end ga-3 mt-2">
                        <Link :href="route('groups.index')" class="text-decoration-none">
                            <v-btn variant="text">Cancelar</v-btn>
                        </Link>
                        <v-btn type="submit" color="primary" :loading="form.processing" prepend-icon="mdi-content-save">
                            Guardar
                        </v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
