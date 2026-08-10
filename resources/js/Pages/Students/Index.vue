<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { AppPageProps, Paginated, ParishSummary, Student } from '@/types';

const props = defineProps<{
    students: Paginated<Student>;
    parishes: ParishSummary[];
    filters: {
        search: string;
        parish_id: string | number | '';
        gender: string;
        is_active: string | boolean | '';
    };
}>();

const page = usePage<AppPageProps>();
const isAdmin = computed(() => page.props.auth.user?.role === 'admin');

const search = ref(props.filters.search ?? '');
const parishId = ref(props.filters.parish_id ? String(props.filters.parish_id) : '');
const gender = ref(props.filters.gender ?? '');
const isActive = ref(
    props.filters.is_active === true || props.filters.is_active === '1'
        ? '1'
        : props.filters.is_active === false || props.filters.is_active === '0'
          ? '0'
          : '',
);

let searchTimer: ReturnType<typeof setTimeout> | null = null;

const headers = [
    { title: 'Nombre', key: 'full_name' },
    { title: 'Parroquia', key: 'parish.name', sortable: false },
    { title: 'Género', key: 'gender', sortable: false },
    { title: 'Edad', key: 'age', sortable: false },
    { title: 'Estado', key: 'is_active', sortable: false },
    { title: 'Acciones', key: 'actions', sortable: false },
];

const statusOptions = [
    { title: 'Todos', value: '' },
    { title: 'Activos', value: '1' },
    { title: 'Inactivos', value: '0' },
];

const genderOptions = [
    { title: 'Todos', value: '' },
    { title: 'Masculino', value: 'M' },
    { title: 'Femenino', value: 'F' },
];

const parishOptions = computed(() => [
    { title: 'Todas', value: '' },
    ...props.parishes.map((p) => ({ title: p.name, value: String(p.id) })),
]);

const itemsLength = computed(() => props.students.total);

const applyFilters = (pageNumber = 1): void => {
    router.get(
        route('students.index'),
        {
            search: search.value || undefined,
            parish_id: parishId.value || undefined,
            gender: gender.value || undefined,
            is_active: isActive.value === '' ? undefined : isActive.value,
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

watch([parishId, gender, isActive], () => applyFilters());

const onOptionsUpdate = (options: { page: number }): void => {
    if (options.page !== props.students.current_page) {
        applyFilters(options.page);
    }
};

const displayName = (student: Student): string =>
    student.full_name ||
    [student.first_name, student.last_name, student.second_last_name].filter(Boolean).join(' ');

const deactivate = (student: Student): void => {
    if (!confirm(`¿Desactivar a ${displayName(student)}?`)) {
        return;
    }

    router.delete(route('students.destroy', student.id), { preserveScroll: true });
};
</script>

<template>
    <AppLayout title="Estudiantes">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Estudiantes</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Registro y seguimiento de catequizandos
                </p>
            </div>
            <Link :href="route('students.create')" class="text-decoration-none">
                <v-btn color="primary" prepend-icon="mdi-plus">Nuevo estudiante</v-btn>
            </Link>
        </div>

        <v-card>
            <v-card-text class="d-flex flex-wrap ga-3">
                <v-text-field
                    v-model="search"
                    label="Buscar"
                    placeholder="Nombre, correo o teléfono"
                    prepend-inner-icon="mdi-magnify"
                    density="comfortable"
                    hide-details
                    clearable
                    class="flex-grow-1"
                    style="min-width: 220px"
                />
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
                    v-model="gender"
                    :items="genderOptions"
                    item-title="title"
                    item-value="value"
                    label="Género"
                    density="comfortable"
                    hide-details
                    style="min-width: 140px"
                />
                <v-select
                    v-model="isActive"
                    :items="statusOptions"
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
                :items="students.data"
                :items-length="itemsLength"
                :items-per-page="students.per_page"
                :page="students.current_page"
                item-value="id"
                class="elevation-0"
                @update:options="onOptionsUpdate"
            >
                <template #item.full_name="{ item }">
                    {{ displayName(item) }}
                </template>

                <template #item.parish.name="{ item }">
                    {{ item.parish?.name || '—' }}
                </template>

                <template #item.gender="{ item }">
                    {{ item.gender === 'M' ? 'Masculino' : item.gender === 'F' ? 'Femenino' : item.gender }}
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
                            @click="router.visit(route('students.show', item.id))"
                        />
                        <v-btn
                            icon="mdi-pencil-outline"
                            size="small"
                            variant="text"
                            color="primary"
                            @click="router.visit(route('students.edit', item.id))"
                        />
                        <v-btn
                            v-if="item.is_active"
                            icon="mdi-account-off-outline"
                            size="small"
                            variant="text"
                            color="warning"
                            @click="deactivate(item)"
                        />
                    </div>
                </template>

                <template #no-data>
                    <div class="text-center py-10 text-medium-emphasis">
                        No se encontraron estudiantes con los filtros actuales.
                    </div>
                </template>
            </v-data-table-server>
        </v-card>
    </AppLayout>
</template>
