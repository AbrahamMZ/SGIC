<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { SchoolYear } from '@/types';

const props = defineProps<{
    schoolYear: SchoolYear;
}>();

const formatDate = (value?: string | null): string => (value ? value.slice(0, 10) : '—');
const formatDateTime = (value?: string | null): string => (value ? value.replace('T', ' ').slice(0, 16) : '—');

const deactivate = (): void => {
    if (!confirm(`¿Desactivar el año lectivo ${props.schoolYear.name}?`)) {
        return;
    }

    router.delete(route('school-years.destroy', props.schoolYear.id));
};

const activate = (): void => {
    if (!confirm(`¿Marcar ${props.schoolYear.name} como año lectivo actual?`)) {
        return;
    }

    router.post(route('school-years.activate', props.schoolYear.id));
};
</script>

<template>
    <AppLayout title="Detalle de año lectivo">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">{{ schoolYear.name }}</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    {{ schoolYear.parish?.name || 'Parroquia' }}
                </p>
            </div>
            <div class="d-flex flex-wrap ga-2">
                <Link :href="route('school-years.index')" class="text-decoration-none">
                    <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
                </Link>
                <Link :href="route('school-years.edit', schoolYear.id)" class="text-decoration-none">
                    <v-btn color="primary" prepend-icon="mdi-pencil">Editar</v-btn>
                </Link>
                <v-btn
                    v-if="schoolYear.is_active && !schoolYear.is_current"
                    color="success"
                    variant="tonal"
                    prepend-icon="mdi-check-circle-outline"
                    @click="activate"
                >
                    Marcar como actual
                </v-btn>
                <v-btn
                    v-if="schoolYear.is_active"
                    color="warning"
                    variant="tonal"
                    prepend-icon="mdi-close-circle-outline"
                    @click="deactivate"
                >
                    Desactivar
                </v-btn>
            </div>
        </div>

        <v-row>
            <v-col cols="12" md="4">
                <v-card class="mb-4">
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis text-uppercase mb-2">Estado</div>
                        <v-chip :color="schoolYear.is_active ? 'success' : 'secondary'" variant="tonal">
                            {{ schoolYear.is_active ? 'Activo' : 'Inactivo' }}
                        </v-chip>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="4">
                <v-card class="mb-4">
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis text-uppercase mb-2">Año actual</div>
                        <v-chip :color="schoolYear.is_current ? 'primary' : 'secondary'" variant="tonal">
                            {{ schoolYear.is_current ? 'Sí' : 'No' }}
                        </v-chip>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="4">
                <v-card class="mb-4">
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis text-uppercase mb-2">Inscripción</div>
                        <div class="text-body-1 font-weight-medium">
                            {{ schoolYear.is_enrollment_open ? 'Ventana abierta' : 'Ventana cerrada' }}
                        </div>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>

        <v-card>
            <v-card-title>Fechas</v-card-title>
            <v-card-text>
                <v-list lines="two">
                    <v-list-item
                        title="Inicio"
                        :subtitle="formatDate(schoolYear.starts_on)"
                        prepend-icon="mdi-calendar-start"
                    />
                    <v-list-item
                        title="Término"
                        :subtitle="formatDate(schoolYear.ends_on)"
                        prepend-icon="mdi-calendar-end"
                    />
                    <v-list-item
                        title="Apertura de inscripción"
                        :subtitle="formatDateTime(schoolYear.enrollment_opens_at)"
                        prepend-icon="mdi-clock-start"
                    />
                    <v-list-item
                        title="Cierre de inscripción"
                        :subtitle="formatDateTime(schoolYear.enrollment_closes_at)"
                        prepend-icon="mdi-clock-end"
                    />
                </v-list>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
