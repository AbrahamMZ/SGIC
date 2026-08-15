<script setup lang="ts">
import { computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { ParishSummary, User } from '@/types';

const props = defineProps<{
    parishes: ParishSummary[];
    users: Array<Pick<User, 'id' | 'name' | 'last_name' | 'role'>>;
    groups: Array<{ id: number; name: string }>;
    catechists: Array<Pick<User, 'id' | 'name' | 'last_name'>>;
    eventTypes: Array<{ title: string; value: string }>;
    defaultParishId: number | null;
}>();

const form = useForm({
    parish_id: props.defaultParishId,
    event_name: '',
    event_type: 'class',
    event_date: '',
    start_time: '',
    end_time: '',
    location: '',
    gps_lat: null as number | null,
    gps_lng: null as number | null,
    gps_radius_meters: 50,
    is_mandatory: false,
    max_attendance_points: 10,
    description: '',
    responsible_user_id: null as number | null,
    group_ids: [] as number[],
    catechist_ids: [] as number[],
    is_recurring: false,
    recurrence_pattern: '',
    is_active: true,
});

const parishOptions = computed(() =>
    props.parishes.map((p) => ({ title: p.name, value: p.id })),
);

const userOptions = computed(() =>
    props.users.map((u) => ({
        title: `${u.name} ${u.last_name}`,
        value: u.id,
    })),
);

const groupOptions = computed(() =>
    props.groups.map((g) => ({ title: g.name, value: g.id })),
);

const catechistOptions = computed(() =>
    props.catechists.map((c) => ({
        title: `${c.name} ${c.last_name}`,
        value: c.id,
    })),
);

const submit = (): void => {
    form.post(route('liturgical-calendar.store'));
};
</script>

<template>
    <AppLayout title="Nuevo evento">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Nuevo evento</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Programa un evento del calendario litúrgico
                </p>
            </div>
            <Link :href="route('liturgical-calendar.index')" class="text-decoration-none">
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
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.event_type"
                                :items="eventTypes"
                                item-title="title"
                                item-value="value"
                                label="Tipo de evento"
                                :error-messages="form.errors.event_type"
                                required
                            />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field
                                v-model="form.event_name"
                                label="Nombre del evento"
                                :error-messages="form.errors.event_name"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model="form.event_date"
                                label="Fecha"
                                type="date"
                                :error-messages="form.errors.event_date"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model="form.start_time"
                                label="Hora inicio"
                                type="time"
                                :error-messages="form.errors.start_time"
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model="form.end_time"
                                label="Hora fin"
                                type="time"
                                :error-messages="form.errors.end_time"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.location"
                                label="Ubicación"
                                :error-messages="form.errors.location"
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model.number="form.gps_lat"
                                type="number"
                                step="any"
                                label="GPS latitud"
                                :error-messages="form.errors.gps_lat"
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model.number="form.gps_lng"
                                type="number"
                                step="any"
                                label="GPS longitud"
                                :error-messages="form.errors.gps_lng"
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model.number="form.gps_radius_meters"
                                type="number"
                                label="Radio GPS (m)"
                                :error-messages="form.errors.gps_radius_meters"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model.number="form.max_attendance_points"
                                type="number"
                                label="Puntos máximos"
                                :error-messages="form.errors.max_attendance_points"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-switch
                                v-model="form.is_mandatory"
                                label="Asistencia obligatoria"
                                color="primary"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.responsible_user_id"
                                :items="userOptions"
                                item-title="title"
                                item-value="value"
                                label="Responsable"
                                clearable
                                :error-messages="form.errors.responsible_user_id"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.group_ids"
                                :items="groupOptions"
                                item-title="title"
                                item-value="value"
                                label="Grupos"
                                multiple
                                chips
                                closable-chips
                                :error-messages="form.errors.group_ids"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.catechist_ids"
                                :items="catechistOptions"
                                item-title="title"
                                item-value="value"
                                label="Catequistas"
                                multiple
                                chips
                                closable-chips
                                :error-messages="form.errors.catechist_ids"
                            />
                        </v-col>
                        <v-col cols="12">
                            <v-textarea
                                v-model="form.description"
                                label="Descripción"
                                rows="3"
                                :error-messages="form.errors.description"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-switch
                                v-model="form.is_recurring"
                                label="Evento recurrente"
                                color="primary"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.recurrence_pattern"
                                label="Patrón de recurrencia"
                                :disabled="!form.is_recurring"
                                :error-messages="form.errors.recurrence_pattern"
                            />
                        </v-col>
                        <v-col cols="12">
                            <v-switch
                                v-model="form.is_active"
                                label="Evento activo"
                                color="primary"
                            />
                        </v-col>
                    </v-row>

                    <div class="d-flex justify-end ga-3 mt-2">
                        <Link :href="route('liturgical-calendar.index')" class="text-decoration-none">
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
