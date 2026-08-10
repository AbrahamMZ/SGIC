<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { AttendanceRecord, LiturgicalEvent, Paginated, ParishSummary } from '@/types';

const props = defineProps<{
    attendances: Paginated<AttendanceRecord>;
    filters: {
        search: string;
        parish_id: string | number | '';
        event_id: string | number | '';
        attendance_status: string;
        date_from: string;
        date_to: string;
    };
    parishes: ParishSummary[];
    events: Pick<LiturgicalEvent, 'id' | 'event_name' | 'event_date' | 'parish_id'>[];
    statuses: string[];
}>();

const search = ref(props.filters.search ?? '');
const parishId = ref(props.filters.parish_id ? String(props.filters.parish_id) : '');
const eventId = ref(props.filters.event_id ? String(props.filters.event_id) : '');
const status = ref(props.filters.attendance_status ?? '');
const dateFrom = ref(props.filters.date_from ?? '');
const dateTo = ref(props.filters.date_to ?? '');

let searchTimer: ReturnType<typeof setTimeout> | null = null;

const statusLabels: Record<string, string> = {
    present: 'Presente',
    late: 'Tarde',
    absent: 'Ausente',
    excused: 'Excusado',
    justified: 'Justificado',
};

const statusColors: Record<string, string> = {
    present: 'success',
    late: 'warning',
    absent: 'error',
    excused: 'info',
    justified: 'primary',
};

const headers = [
    { title: 'Estudiante', key: 'student' },
    { title: 'Evento', key: 'event' },
    { title: 'Estado', key: 'attendance_status' },
    { title: 'Registro', key: 'recorded_at' },
    { title: 'Acciones', key: 'actions', sortable: false },
];

const statusOptions = computed(() => [
    { title: 'Todos', value: '' },
    ...props.statuses.map((s) => ({ title: statusLabels[s] ?? s, value: s })),
]);

const eventOptions = computed(() => [
    { title: 'Todos', value: '' },
    ...props.events.map((e) => ({
        title: `${e.event_name} (${e.event_date})`,
        value: String(e.id),
    })),
]);

const parishOptions = computed(() => [
    { title: 'Todas', value: '' },
    ...props.parishes.map((p) => ({ title: p.name, value: String(p.id) })),
]);

const applyFilters = (pageNumber = 1): void => {
    router.get(
        route('attendance.index'),
        {
            search: search.value || undefined,
            parish_id: parishId.value || undefined,
            event_id: eventId.value || undefined,
            attendance_status: status.value || undefined,
            date_from: dateFrom.value || undefined,
            date_to: dateTo.value || undefined,
            page: pageNumber > 1 ? pageNumber : undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

watch(search, () => {
    if (searchTimer) {
        clearTimeout(searchTimer);
    }
    searchTimer = setTimeout(() => applyFilters(), 350);
});

watch([parishId, eventId, status, dateFrom, dateTo], () => applyFilters());

const onOptionsUpdate = (options: { page: number }): void => {
    if (options.page !== props.attendances.current_page) {
        applyFilters(options.page);
    }
};

const studentName = (row: AttendanceRecord): string => {
    const s = row.student;
    if (!s) {
        return '—';
    }

    return (
        s.full_name ||
        [s.first_name, s.last_name, s.second_last_name].filter(Boolean).join(' ')
    );
};
</script>

<template>
    <AppLayout title="Asistencias">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Asistencias</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Registro por QR y seguimiento de presencia en eventos.
                </p>
            </div>
            <v-btn
                color="primary"
                prepend-icon="mdi-qrcode-scan"
                :href="route('attendance.scan')"
            >
                Escanear QR
            </v-btn>
        </div>

        <v-card class="mb-4">
            <v-card-text class="d-flex flex-wrap ga-3">
                <v-text-field
                    v-model="search"
                    label="Buscar estudiante / QR"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 220px"
                />
                <v-select
                    v-if="parishes.length"
                    v-model="parishId"
                    :items="parishOptions"
                    label="Parroquia"
                    density="compact"
                    hide-details
                    style="max-width: 200px"
                />
                <v-select
                    v-model="eventId"
                    :items="eventOptions"
                    label="Evento"
                    density="compact"
                    hide-details
                    style="max-width: 260px"
                />
                <v-select
                    v-model="status"
                    :items="statusOptions"
                    label="Estado"
                    density="compact"
                    hide-details
                    style="max-width: 160px"
                />
                <v-text-field
                    v-model="dateFrom"
                    label="Desde"
                    type="date"
                    density="compact"
                    hide-details
                    style="max-width: 160px"
                />
                <v-text-field
                    v-model="dateTo"
                    label="Hasta"
                    type="date"
                    density="compact"
                    hide-details
                    style="max-width: 160px"
                />
            </v-card-text>
        </v-card>

        <v-card>
            <v-data-table-server
                :headers="headers"
                :items="attendances.data"
                :items-length="attendances.total"
                :page="attendances.current_page"
                :items-per-page="attendances.per_page"
                item-value="id"
                @update:options="onOptionsUpdate"
            >
                <template #item.student="{ item }">
                    {{ studentName(item) }}
                </template>
                <template #item.event="{ item }">
                    <div>
                        <div>{{ item.event?.event_name ?? '—' }}</div>
                        <div class="text-caption text-medium-emphasis">
                            {{ item.event?.event_date ?? '' }}
                        </div>
                    </div>
                </template>
                <template #item.attendance_status="{ item }">
                    <v-chip
                        size="small"
                        :color="statusColors[item.attendance_status] ?? 'default'"
                        variant="tonal"
                    >
                        {{ statusLabels[item.attendance_status] ?? item.attendance_status }}
                    </v-chip>
                </template>
                <template #item.recorded_at="{ item }">
                    {{ item.recorded_at ? new Date(item.recorded_at).toLocaleString('es-MX') : '—' }}
                </template>
                <template #item.actions="{ item }">
                    <v-btn
                        v-if="['absent', 'late', 'present'].includes(item.attendance_status)"
                        size="small"
                        variant="text"
                        color="primary"
                        :href="route('attendance.justify', item.id)"
                    >
                        Justificar
                    </v-btn>
                </template>
                <template #no-data>
                    <div class="text-center py-8 text-medium-emphasis">
                        No hay asistencias registradas con estos filtros.
                    </div>
                </template>
            </v-data-table-server>
        </v-card>
    </AppLayout>
</template>
