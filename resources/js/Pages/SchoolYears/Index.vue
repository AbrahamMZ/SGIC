<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Paginated, ParishSummary, SchoolYear } from '@/types';

const props = defineProps<{
    schoolYears: Paginated<SchoolYear>;
    filters: {
        parish_id: string | number | '';
        is_active: string | boolean | '';
    };
    parishes: ParishSummary[];
}>();

const parishId = ref(props.filters.parish_id ? String(props.filters.parish_id) : '');
const isActive = ref(
    props.filters.is_active === true || props.filters.is_active === '1'
        ? '1'
        : props.filters.is_active === false || props.filters.is_active === '0'
          ? '0'
          : '',
);

const headers = [
    { title: 'Nombre', key: 'name' },
    { title: 'Parroquia', key: 'parish' },
    { title: 'Inicio', key: 'starts_on' },
    { title: 'Término', key: 'ends_on' },
    { title: 'Actual', key: 'is_current', sortable: false },
    { title: 'Estado', key: 'is_active', sortable: false },
    { title: 'Acciones', key: 'actions', sortable: false },
];

const statusOptions = [
    { title: 'Todos', value: '' },
    { title: 'Activos', value: '1' },
    { title: 'Inactivos', value: '0' },
];

const parishOptions = computed(() => [
    { title: 'Todas', value: '' },
    ...props.parishes.map((parish) => ({ title: parish.name, value: String(parish.id) })),
]);

const itemsLength = computed(() => props.schoolYears.total);

const applyFilters = (page = 1): void => {
    router.get(
        route('school-years.index'),
        {
            parish_id: parishId.value || undefined,
            is_active: isActive.value === '' ? undefined : isActive.value,
            page: page > 1 ? page : undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },
    );
};

watch([parishId, isActive], () => applyFilters());

const onOptionsUpdate = (options: { page: number }): void => {
    if (options.page !== props.schoolYears.current_page) {
        applyFilters(options.page);
    }
};

const formatDate = (value?: string | null): string => (value ? value.slice(0, 10) : '—');

const deactivate = (schoolYear: SchoolYear): void => {
    if (!confirm(`¿Desactivar el año lectivo ${schoolYear.name}?`)) {
        return;
    }

    router.delete(route('school-years.destroy', schoolYear.id), {
        preserveScroll: true,
    });
};

const activate = (schoolYear: SchoolYear): void => {
    if (!confirm(`¿Marcar ${schoolYear.name} como año lectivo actual?`)) {
        return;
    }

    router.post(route('school-years.activate', schoolYear.id), {}, { preserveScroll: true });
};
</script>

<template>
    <AppLayout title="Años lectivos">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Años lectivos</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Ventanas de inscripción y año actual por parroquia
                </p>
            </div>
            <Link :href="route('school-years.create')" class="text-decoration-none">
                <v-btn color="primary" prepend-icon="mdi-plus">
                    Nuevo año lectivo
                </v-btn>
            </Link>
        </div>

        <v-card>
            <v-card-text class="d-flex flex-wrap ga-3">
                <v-select
                    v-if="parishes.length > 1"
                    v-model="parishId"
                    :items="parishOptions"
                    item-title="title"
                    item-value="value"
                    label="Parroquia"
                    density="comfortable"
                    hide-details
                    style="min-width: 200px"
                />
                <v-select
                    v-model="isActive"
                    :items="statusOptions"
                    item-title="title"
                    item-value="value"
                    label="Estado"
                    density="comfortable"
                    hide-details
                    style="min-width: 160px"
                />
            </v-card-text>

            <v-data-table-server
                :headers="headers"
                :items="schoolYears.data"
                :items-length="itemsLength"
                :items-per-page="schoolYears.per_page"
                :page="schoolYears.current_page"
                item-value="id"
                class="elevation-0"
                @update:options="onOptionsUpdate"
            >
                <template #item.parish="{ item }">
                    {{ item.parish?.name || '—' }}
                </template>

                <template #item.starts_on="{ item }">
                    {{ formatDate(item.starts_on) }}
                </template>

                <template #item.ends_on="{ item }">
                    {{ formatDate(item.ends_on) }}
                </template>

                <template #item.is_current="{ item }">
                    <v-chip
                        size="small"
                        :color="item.is_current ? 'primary' : 'secondary'"
                        variant="tonal"
                    >
                        {{ item.is_current ? 'Actual' : 'No' }}
                    </v-chip>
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
                            @click="router.visit(route('school-years.show', item.id))"
                        />
                        <v-btn
                            icon="mdi-pencil-outline"
                            size="small"
                            variant="text"
                            color="primary"
                            @click="router.visit(route('school-years.edit', item.id))"
                        />
                        <v-btn
                            v-if="item.is_active && !item.is_current"
                            icon="mdi-check-circle-outline"
                            size="small"
                            variant="text"
                            color="success"
                            @click="activate(item)"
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
                        No se encontraron años lectivos con los filtros actuales.
                    </div>
                </template>
            </v-data-table-server>
        </v-card>
    </AppLayout>
</template>
