<script setup lang="ts">
import { computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { DashboardStats, UserRole } from '@/types';

const props = defineProps<{
    stats: DashboardStats;
}>();

const roleLabels: Record<UserRole, string> = {
    admin: 'Administrador global',
    secretario: 'Secretario',
    catequista: 'Catequista',
    tesorera: 'Tesorera',
    padre: 'Padre',
};

const scopeHint = computed(() =>
    props.stats.user_role === 'admin' ? 'En todas las parroquias' : 'En tu parroquia',
);

const kpiCards = computed(() => {
    const cards = [
        {
            key: 'students',
            title: 'Estudiantes activos',
            value: props.stats.total_students,
            hint: scopeHint.value,
            icon: 'mdi-account-school',
            color: 'primary',
        },
        {
            key: 'enrollments',
            title: `Inscripciones ${props.stats.current_school_year}`,
            value: props.stats.total_enrollments,
            hint: 'Año lectivo actual',
            icon: 'mdi-clipboard-check',
            color: 'success',
        },
    ];

    if (props.stats.user_role === 'admin') {
        cards.push({
            key: 'parishes',
            title: 'Parroquias activas',
            value: props.stats.total_parishes ?? 0,
            hint: 'Parroquias activas',
            icon: 'mdi-church',
            color: 'info',
        });
    }

    cards.push({
        key: 'events',
        title: 'Eventos próximos',
        value: props.stats.upcoming_events.length,
        hint: 'Próximos 5 registrados',
        icon: 'mdi-calendar-star',
        color: 'warning',
    });

    return cards;
});

const hasEvents = computed(() => props.stats.upcoming_events.length > 0);

const formatDate = (value: string): string => {
    const date = new Date(`${value}T00:00:00`);
    if (Number.isNaN(date.getTime())) {
        return value;
    }

    return new Intl.DateTimeFormat('es-MX', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    }).format(date);
};
</script>

<template>
    <AppLayout title="Dashboard">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Dashboard</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    {{ roleLabels[stats.user_role] }}
                    <span v-if="stats.user_parish"> · {{ stats.user_parish.name }}</span>
                </p>
            </div>
            <v-chip color="primary" variant="tonal" prepend-icon="mdi-calendar-range">
                Año lectivo {{ stats.current_school_year }}
            </v-chip>
        </div>

        <v-card
            v-if="stats.user_parish"
            class="mb-6"
            variant="outlined"
        >
            <v-card-text class="d-flex align-center ga-4">
                <v-avatar color="primary" variant="tonal" rounded="lg">
                    <v-icon icon="mdi-map-marker" />
                </v-avatar>
                <div>
                    <div class="text-subtitle-1 font-weight-medium">
                        Parroquia: {{ stats.user_parish.name }}
                    </div>
                    <div v-if="stats.user_parish.address" class="text-body-2 text-medium-emphasis">
                        {{ stats.user_parish.address }}
                    </div>
                </div>
            </v-card-text>
        </v-card>

        <v-row class="mb-2">
            <v-col
                v-for="card in kpiCards"
                :key="card.key"
                cols="12"
                sm="6"
                lg="3"
            >
                <v-card class="h-100 kpi-card">
                    <v-card-text>
                        <div class="d-flex justify-space-between align-start mb-4">
                            <div class="text-caption text-medium-emphasis text-uppercase">
                                {{ card.title }}
                            </div>
                            <v-avatar :color="card.color" variant="tonal" size="40" rounded="lg">
                                <v-icon :icon="card.icon" :color="card.color" />
                            </v-avatar>
                        </div>
                        <div class="text-h3 font-weight-bold mb-1" :class="`text-${card.color}`">
                            {{ card.value.toLocaleString('es-MX') }}
                        </div>
                        <div class="text-caption text-medium-emphasis">
                            {{ card.hint }}
                        </div>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>

        <v-card>
            <v-card-title class="d-flex align-center ga-2">
                <v-icon icon="mdi-calendar-clock" color="primary" />
                Próximos eventos litúrgicos
            </v-card-title>

            <v-card-text v-if="hasEvents" class="pt-0">
                <v-list lines="two">
                    <v-list-item
                        v-for="event in stats.upcoming_events"
                        :key="event.id"
                        :title="event.event_name"
                        :subtitle="event.event_type"
                    >
                        <template #prepend>
                            <v-avatar color="primary" variant="tonal" rounded="lg">
                                <v-icon icon="mdi-candle" color="primary" />
                            </v-avatar>
                        </template>
                        <template #append>
                            <v-chip size="small" variant="tonal" color="primary">
                                {{ formatDate(event.event_date) }}
                            </v-chip>
                        </template>
                    </v-list-item>
                </v-list>
            </v-card-text>

            <v-card-text v-else>
                <div class="text-center py-10">
                    <v-icon icon="mdi-calendar-blank-outline" size="48" color="secondary" class="mb-3" />
                    <div class="text-subtitle-1 font-weight-medium mb-1">
                        No hay eventos próximos
                    </div>
                    <div class="text-body-2 text-medium-emphasis">
                        Cuando se registren fechas litúrgicas aparecerán aquí.
                    </div>
                </div>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>

<style scoped>
.kpi-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(30, 64, 175, 0.08);
}
</style>
