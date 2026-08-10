<script setup lang="ts">
import { computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { ParishSummary } from '@/types';

interface StudentOption {
    id: number;
    first_name: string;
    last_name: string;
    second_last_name?: string | null;
    parish_id: number;
    date_of_birth: string;
    is_baptized: boolean;
    first_communion_date?: string | null;
}

const props = defineProps<{
    students: StudentOption[];
    parishes: ParishSummary[];
    sacramentTypes: string[];
    defaultParishId: number | null;
    minAges: Record<string, number>;
}>();

const typeLabels: Record<string, string> = {
    bautismo: 'Bautismo',
    primera_comunion: 'Primera Comunión',
    confirmacion: 'Confirmación',
};

const form = useForm({
    student_id: null as number | null,
    parish_id: props.defaultParishId,
    sacrament_type: 'primera_comunion',
    sacrament_date: new Date().toISOString().slice(0, 10),
    church_name: '',
    minister_name: '',
    minister_title: 'Padre',
    godfather_name: '',
    godmother_name: '',
    baptism_parish: '',
    baptism_date: '',
    baptism_certificate_number: '',
    notes: '',
    is_verified: true,
    generate_certificate: true,
});

const studentItems = computed(() =>
    props.students.map((s) => ({
        title: [s.first_name, s.last_name, s.second_last_name].filter(Boolean).join(' '),
        value: s.id,
    })),
);

const submit = (): void => {
    form.post(route('sacraments.store'));
};
</script>

<template>
    <AppLayout title="Registrar sacramento">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Registrar sacramento</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Confirmación requiere Comunión · edades mín. {{ minAges.primera_comunion }}/{{ minAges.confirmacion }}
                </p>
            </div>
            <Link :href="route('sacraments.index')" class="text-decoration-none">
                <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
            </Link>
        </div>

        <v-card max-width="860">
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-row>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.student_id"
                                :items="studentItems"
                                label="Estudiante"
                                :error-messages="form.errors.student_id"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.parish_id"
                                :items="parishes"
                                item-title="name"
                                item-value="id"
                                label="Parroquia"
                                :error-messages="form.errors.parish_id"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.sacrament_type"
                                :items="sacramentTypes.map((t) => ({ title: typeLabels[t] ?? t, value: t }))"
                                label="Tipo"
                                :error-messages="form.errors.sacrament_type"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.sacrament_date"
                                type="date"
                                label="Fecha"
                                :error-messages="form.errors.sacrament_date"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field v-model="form.church_name" label="Iglesia / lugar" />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-text-field v-model="form.minister_title" label="Título ministro" />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-text-field v-model="form.minister_name" label="Nombre ministro" />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field v-model="form.godfather_name" label="Padrino" />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field v-model="form.godmother_name" label="Madrina" />
                        </v-col>
                        <v-col cols="12">
                            <v-textarea v-model="form.notes" label="Notas" rows="2" />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-switch v-model="form.is_verified" label="Marcar verificado" color="primary" />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-switch v-model="form.generate_certificate" label="Generar certificado PDF" color="primary" />
                        </v-col>
                    </v-row>
                    <div class="d-flex justify-end ga-3">
                        <Link :href="route('sacraments.index')" class="text-decoration-none">
                            <v-btn variant="text">Cancelar</v-btn>
                        </Link>
                        <v-btn color="primary" type="submit" :loading="form.processing">Guardar</v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
