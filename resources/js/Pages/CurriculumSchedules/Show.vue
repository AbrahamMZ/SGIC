<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface ScheduleItem {
    id: number;
    title: string;
    scheduled_on: string;
    start_time?: string | null;
    end_time?: string | null;
    event_type: string;
    liturgical_calendar_id?: number | null;
    liturgical_calendar?: { id: number; event_name: string } | null;
}

interface ScheduleShow {
    id: number;
    title: string;
    description?: string | null;
    is_active: boolean;
    parish?: { name: string } | null;
    school_year?: { name: string } | null;
    academic_level?: { level_name: string; level_code: string } | null;
    items?: ScheduleItem[];
}

const props = defineProps<{
    schedule: ScheduleShow;
    canManage: boolean;
}>();

const formatDate = (value?: string | null): string => (value ? value.slice(0, 10) : '—');
const formatTime = (value?: string | null): string => (value ? value.slice(0, 5) : '—');

const materialize = (): void => {
    if (!confirm('¿Materializar esta retícula en el calendario litúrgico?')) {
        return;
    }

    router.post(route('curriculum-schedules.materialize', props.schedule.id));
};

const deactivate = (): void => {
    if (!confirm('¿Desactivar esta retícula?')) {
        return;
    }

    router.delete(route('curriculum-schedules.destroy', props.schedule.id));
};
</script>

<template>
    <AppLayout title="Retícula">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">{{ schedule.title }}</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    {{ schedule.parish?.name }} · {{ schedule.school_year?.name }} ·
                    {{ schedule.academic_level ? `${schedule.academic_level.level_code} — ${schedule.academic_level.level_name}` : '' }}
                </p>
            </div>
            <div class="d-flex flex-wrap ga-2">
                <Link :href="route('curriculum-schedules.index')" class="text-decoration-none">
                    <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
                </Link>
                <v-btn
                    v-if="canManage && schedule.is_active"
                    color="primary"
                    prepend-icon="mdi-calendar-export"
                    @click="materialize"
                >
                    Materializar
                </v-btn>
                <v-btn
                    v-if="canManage && schedule.is_active"
                    color="warning"
                    variant="tonal"
                    prepend-icon="mdi-close-circle-outline"
                    @click="deactivate"
                >
                    Desactivar
                </v-btn>
            </div>
        </div>

        <v-alert v-if="schedule.description" type="info" variant="tonal" class="mb-4">
            {{ schedule.description }}
        </v-alert>

        <v-card>
            <v-card-title>Sesiones</v-card-title>
            <v-table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Horario</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Evento</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in schedule.items" :key="item.id">
                        <td>{{ formatDate(item.scheduled_on) }}</td>
                        <td>{{ formatTime(item.start_time) }} – {{ formatTime(item.end_time) }}</td>
                        <td>{{ item.title }}</td>
                        <td>{{ item.event_type }}</td>
                        <td>
                            <Link
                                v-if="item.liturgical_calendar_id"
                                :href="route('liturgical-calendar.show', item.liturgical_calendar_id)"
                            >
                                {{ item.liturgical_calendar?.event_name || `Evento #${item.liturgical_calendar_id}` }}
                            </Link>
                            <span v-else class="text-medium-emphasis">Pendiente</span>
                        </td>
                    </tr>
                </tbody>
            </v-table>
        </v-card>
    </AppLayout>
</template>
