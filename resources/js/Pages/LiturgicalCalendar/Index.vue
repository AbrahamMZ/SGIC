<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { AppPageProps, LiturgicalEvent, Paginated, ParishSummary } from '@/types';

const props = defineProps<{
    events: Paginated<LiturgicalEvent>;
    parishes: ParishSummary[];
    eventTypes: Array<{ title: string; value: string }>;
    filters: {
        parish_id: string | number | '';
        event_type: string;
        start_date: string;
        end_date: string;
        is_active: string | boolean | '';
    };
}>();

const page = usePage<AppPageProps>();
const isAdmin = computed(() => page.props.auth.user?.role === 'admin');

const parishId = ref(props.filters.parish_id ? String(props.filters.parish_id) : '');
const eventType = ref(props.filters.event_type ?? '');
const startDate = ref(props.filters.start_date ?? '');
const endDate = ref(props.filters.end_date ?? '');
const isActive = ref(
    props.filters.is_active === true || props.filters.is_active === '1'
        ? '1'
        : props.filters.is_active === false || props.filters.is_active === '0'
          ? '0'
          : '',
);

const headers = [
    { title: 'Evento', key: 'event_name' },
    { title: 'Tipo', key: 'event_type', sortable: false },
    { title: 'Fecha', key: 'event_date' },
    { title: 'Parroquia', key: 'parish.name', sortable: false },
    { title: 'Estado', key: 'is_active', sortable: false },
    { title: 'Acciones', key: 'actions', sortable: false },
];

const typeOptions = computed(() => [
    { title: 'Todos', value: '' },
    ...props.eventTypes,
]);

const parishOptions = computed(() => [
    { title: 'Todas', value: '' },
    ...props.parishes.map((p) => ({ title: p.name, value: String(p.id) })),
]);

const activeOptions = [
    { title: 'Todos', value: '' },
    { title: 'Activos', value: '1' },
    { title: 'Inactivos', value: '0' },
];

const typeLabel = (value: string): string =>
    props.eventTypes.find((t) => t.value === value)?.title || value;

const formatDate = (value?: string | null): string => (value ? value.slice(0, 10) : '—');

const applyFilters = (pageNumber = 1): void => {
    router.get(
        route('liturgical-calendar.index'),
        {
            parish_id: parishId.value || undefined,
            event_type: eventType.value || undefined,
            start_date: startDate.value || undefined,
            end_date: endDate.value || undefined,
            is_active: isActive.value === '' ? undefined : isActive.value,
            page: pageNumber > 1 ? pageNumber : undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

watch([parishId, eventType, startDate, endDate, isActive], () => applyFilters());

const onOptionsUpdate = (options: { page: number }): void => {
    if (options.page !== props.events.current_page) {
        applyFilters(options.page);
    }
};

const deactivate = (event: LiturgicalEvent): void => {
    if (!confirm(`¿Desactivar el evento ${event.event_name}?`)) {
        return;
    }

    router.delete(route('liturgical-calendar.destroy', event.id), { preserveScroll: true });
};
</script>

<template>
    <AppLayout title="Calendario litúrgico">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Calendario litúrgico</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Eventos parroquiales próximos y programados
                </p>
            </div>
            <Link :href="route('liturgical-calendar.create')" class="text-decoration-none">
                <v-btn color="primary" prepend-icon="mdi-plus">Nuevo evento</v-btn>
            </Link>
        </div>

        <v-card>
            <v-card-text class="d-flex flex-wrap ga-3">
                <v-select
                    v-if="isAdmin"
                    v-model="parishId"
                    :items="parishOptions"
                    item-title="title"
                    item-value="value"
                    label="Parroquia"
                    density="comfortable"
                    hide-details
                    style="min-width: 180px"
                />
                <v-select
                    v-model="eventType"
                    :items="typeOptions"
                    item-title="title"
                    item-value="value"
                    label="Tipo"
                    density="comfortable"
                    hide-details
                    style="min-width: 160px"
                />
                <v-text-field
                    v-model="startDate"
                    label="Desde"
                    type="date"
                    density="comfortable"
                    hide-details
                    style="min-width: 150px"
                />
                <v-text-field
                    v-model="endDate"
                    label="Hasta"
                    type="date"
                    density="comfortable"
                    hide-details
                    style="min-width: 150px"
                />
                <v-select
                    v-model="isActive"
                    :items="activeOptions"
                    item-title="title"
                    item-value="value"
                    label="Estado"
                    density="comfortable"
                    hide-details
                    style="min-width: 140px"
                />
            </v-card-text>

            <v-data-table-server
                :headers="headers"
                :items="events.data"
                :items-length="events.total"
                :items-per-page="events.per_page"
                :page="events.current_page"
                item-value="id"
                class="elevation-0"
                @update:options="onOptionsUpdate"
            >
                <template #item.event_type="{ item }">
                    {{ typeLabel(item.event_type) }}
                </template>

                <template #item.event_date="{ item }">
                    {{ formatDate(item.event_date) }}
                </template>

                <template #item.parish.name="{ item }">
                    {{ item.parish?.name || '—' }}
                </template>

                <template #item.is_active="{ item }">
                    <v-chip
                        size="small"
                        :color="item.is_active ? 'success' : 'secondary'"
                        variant="tonal"
                    >
                        {{ item.is_active ? 'Activo' : 'Inactivo' }}
                    </v-chip>
                </template>

                <template #item.actions="{ item }">
                    <div class="d-flex ga-1">
                        <v-btn
                            icon="mdi-eye-outline"
                            size="small"
                            variant="text"
                            color="primary"
                            @click="router.visit(route('liturgical-calendar.show', item.id))"
                        />
                        <v-btn
                            icon="mdi-pencil-outline"
                            size="small"
                            variant="text"
                            color="primary"
                            @click="router.visit(route('liturgical-calendar.edit', item.id))"
                        />
                        <v-btn
                            v-if="item.is_active"
                            icon="mdi-close-circle-outline"
                            size="small"
                            variant="text"
                            color="warning"
                            @click="deactivate(item)"
                        />
                    </div>
                </template>

                <template #no-data>
                    <div class="text-center py-10 text-medium-emphasis">
                        No se encontraron eventos con los filtros actuales.
                    </div>
                </template>
            </v-data-table-server>
        </v-card>
    </AppLayout>
</template>
