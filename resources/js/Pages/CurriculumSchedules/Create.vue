<script setup lang="ts">
import { computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { AcademicLevelSummary, ParishSummary, SchoolYear } from '@/types';

interface ScheduleItemDraft {
    scheduled_on: string;
    start_time: string;
    end_time: string;
    event_type: string;
    title: string;
}

const props = defineProps<{
    parishes: ParishSummary[];
    schoolYears: SchoolYear[];
    academicLevels: AcademicLevelSummary[];
    defaultParishId: number | null;
    currentSchoolYearId: number | null;
    eventTypes: Array<{ title: string; value: string }>;
}>();

const emptyItem = (): ScheduleItemDraft => ({
    scheduled_on: '',
    start_time: '10:00',
    end_time: '11:00',
    event_type: 'class',
    title: '',
});

const form = useForm({
    parish_id: props.defaultParishId,
    school_year_id: props.currentSchoolYearId,
    academic_level_id: null as number | null,
    title: '',
    description: '',
    items: [emptyItem()] as ScheduleItemDraft[],
});

const parishOptions = computed(() => props.parishes.map((p) => ({ title: p.name, value: p.id })));
const yearOptions = computed(() => props.schoolYears.map((y) => ({ title: y.name, value: y.id })));
const levelOptions = computed(() =>
    props.academicLevels.map((l) => ({ title: `${l.level_code} — ${l.level_name}`, value: l.id })),
);

const addItem = (): void => {
    form.items.push(emptyItem());
};

const removeItem = (index: number): void => {
    if (form.items.length === 1) {
        return;
    }

    form.items.splice(index, 1);
};

const submit = (): void => {
    form.post(route('curriculum-schedules.store'));
};
</script>

<template>
    <AppLayout title="Nueva retícula">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Nueva retícula</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Defina fechas y sesiones para un nivel académico
                </p>
            </div>
            <Link :href="route('curriculum-schedules.index')" class="text-decoration-none">
                <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
            </Link>
        </div>

        <v-card>
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-row>
                        <v-col cols="12" md="4">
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
                        <v-col cols="12" md="4">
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
                        <v-col cols="12" md="4">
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
                        <v-col cols="12" md="8">
                            <v-text-field
                                v-model="form.title"
                                label="Título"
                                :error-messages="form.errors.title"
                                required
                            />
                        </v-col>
                        <v-col cols="12">
                            <v-textarea
                                v-model="form.description"
                                label="Descripción"
                                rows="2"
                                :error-messages="form.errors.description"
                            />
                        </v-col>
                    </v-row>

                    <div class="d-flex align-center justify-space-between mt-4 mb-3">
                        <div class="text-subtitle-1 font-weight-medium">Sesiones</div>
                        <v-btn variant="tonal" prepend-icon="mdi-plus" @click="addItem">Agregar sesión</v-btn>
                    </div>
                    <div v-if="form.errors.items" class="text-error text-body-2 mb-3">
                        {{ form.errors.items }}
                    </div>

                    <v-card
                        v-for="(item, index) in form.items"
                        :key="index"
                        variant="outlined"
                        class="mb-3"
                    >
                        <v-card-text>
                            <v-row>
                                <v-col cols="12" md="4">
                                    <v-text-field
                                        v-model="item.title"
                                        label="Título de la sesión"
                                        :error-messages="form.errors[`items.${index}.title`]"
                                        required
                                    />
                                </v-col>
                                <v-col cols="12" md="3">
                                    <v-text-field
                                        v-model="item.scheduled_on"
                                        type="date"
                                        label="Fecha"
                                        :error-messages="form.errors[`items.${index}.scheduled_on`]"
                                        required
                                    />
                                </v-col>
                                <v-col cols="12" md="2">
                                    <v-text-field
                                        v-model="item.start_time"
                                        type="time"
                                        label="Inicio"
                                        :error-messages="form.errors[`items.${index}.start_time`]"
                                    />
                                </v-col>
                                <v-col cols="12" md="2">
                                    <v-text-field
                                        v-model="item.end_time"
                                        type="time"
                                        label="Fin"
                                        :error-messages="form.errors[`items.${index}.end_time`]"
                                    />
                                </v-col>
                                <v-col cols="12" md="3">
                                    <v-select
                                        v-model="item.event_type"
                                        :items="eventTypes"
                                        item-title="title"
                                        item-value="value"
                                        label="Tipo"
                                        :error-messages="form.errors[`items.${index}.event_type`]"
                                    />
                                </v-col>
                                <v-col cols="12" md="1" class="d-flex align-center">
                                    <v-btn
                                        icon="mdi-delete-outline"
                                        variant="text"
                                        color="error"
                                        :disabled="form.items.length === 1"
                                        @click="removeItem(index)"
                                    />
                                </v-col>
                            </v-row>
                        </v-card-text>
                    </v-card>

                    <div class="d-flex justify-end ga-3 mt-4">
                        <Link :href="route('curriculum-schedules.index')" class="text-decoration-none">
                            <v-btn variant="text">Cancelar</v-btn>
                        </Link>
                        <v-btn color="primary" type="submit" :loading="form.processing">
                            Guardar retícula
                        </v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
