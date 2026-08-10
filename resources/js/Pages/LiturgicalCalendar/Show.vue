<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { LiturgicalEvent } from '@/types';

const props = defineProps<{
    event: LiturgicalEvent;
}>();

const typeLabels: Record<string, string> = {
    class: 'Clase',
    mass_ordinary: 'Misa ordinaria',
    mass_precept: 'Misa de precepto',
    mass_festivity: 'Misa de festividad',
    holy_hour: 'Hora santa',
    retreat: 'Retiro',
    mass: 'Misa',
    other: 'Otro',
};

const formatDate = (value?: string | null): string => (value ? value.slice(0, 10) : '—');
const formatTime = (value?: string | null): string => {
    if (!value) {
        return '—';
    }

    return value.length >= 5 ? value.slice(0, 5) : value;
};

const deactivate = (): void => {
    if (!confirm(`¿Desactivar el evento ${props.event.event_name}?`)) {
        return;
    }

    router.delete(route('liturgical-calendar.destroy', props.event.id));
};
</script>

<template>
    <AppLayout title="Detalle de evento">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">{{ event.event_name }}</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    {{ typeLabels[event.event_type] || event.event_type }} · {{ formatDate(event.event_date) }}
                </p>
            </div>
            <div class="d-flex flex-wrap ga-2">
                <Link :href="route('liturgical-calendar.index')" class="text-decoration-none">
                    <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
                </Link>
                <Link :href="route('liturgical-calendar.edit', event.id)" class="text-decoration-none">
                    <v-btn color="primary" prepend-icon="mdi-pencil">Editar</v-btn>
                </Link>
                <v-btn
                    v-if="event.is_active"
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
                        <v-chip :color="event.is_active ? 'success' : 'secondary'" variant="tonal">
                            {{ event.is_active ? 'Activo' : 'Inactivo' }}
                        </v-chip>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="4">
                <v-card class="mb-4">
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis text-uppercase mb-2">Parroquia</div>
                        <div class="text-body-1 font-weight-medium">{{ event.parish?.name || '—' }}</div>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="4">
                <v-card class="mb-4">
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis text-uppercase mb-2">Recurrente</div>
                        <v-chip :color="event.is_recurring ? 'info' : 'secondary'" variant="tonal">
                            {{ event.is_recurring ? 'Sí' : 'No' }}
                        </v-chip>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>

        <v-card>
            <v-card-title>Detalle del evento</v-card-title>
            <v-card-text>
                <v-list lines="two">
                    <v-list-item
                        title="Horario"
                        :subtitle="`${formatTime(event.start_time)} – ${formatTime(event.end_time)}`"
                        prepend-icon="mdi-clock-outline"
                    />
                    <v-list-item
                        title="Ubicación"
                        :subtitle="event.location || 'Sin ubicación'"
                        prepend-icon="mdi-map-marker-outline"
                    />
                    <v-list-item
                        title="Responsable"
                        :subtitle="event.responsible_user
                            ? (event.responsible_user.full_name || `${event.responsible_user.name} ${event.responsible_user.last_name}`)
                            : 'Sin responsable'"
                        prepend-icon="mdi-account-outline"
                    />
                    <v-list-item
                        title="Descripción"
                        :subtitle="event.description || 'Sin descripción'"
                        prepend-icon="mdi-note-text-outline"
                    />
                    <v-list-item
                        v-if="event.is_recurring"
                        title="Patrón de recurrencia"
                        :subtitle="event.recurrence_pattern || '—'"
                        prepend-icon="mdi-repeat"
                    />
                </v-list>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
