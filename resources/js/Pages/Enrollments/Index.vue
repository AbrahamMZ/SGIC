<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type {
    AcademicLevelSummary,
    AppPageProps,
    Enrollment,
    Paginated,
    ParishSummary,
    Student,
} from '@/types';

const props = defineProps<{
    enrollments: Paginated<Enrollment>;
    students: Student[];
    academicLevels: AcademicLevelSummary[];
    parishes: ParishSummary[];
    currentSchoolYear: string;
    filters: {
        student_id: string | number | '';
        academic_level_id: string | number | '';
        parish_id: string | number | '';
        school_year: string;
        status: string;
        is_active: string | boolean | '';
    };
}>();

const page = usePage<AppPageProps>();
const isAdmin = computed(() => page.props.auth.user?.role === 'admin');

const studentId = ref(props.filters.student_id ? String(props.filters.student_id) : '');
const levelId = ref(props.filters.academic_level_id ? String(props.filters.academic_level_id) : '');
const parishId = ref(props.filters.parish_id ? String(props.filters.parish_id) : '');
const schoolYear = ref(props.filters.school_year || props.currentSchoolYear);
const status = ref(props.filters.status ?? '');
const isActive = ref(
    props.filters.is_active === true || props.filters.is_active === '1'
        ? '1'
        : props.filters.is_active === false || props.filters.is_active === '0'
          ? '0'
          : '',
);

const headers = [
    { title: 'Estudiante', key: 'student.full_name' },
    { title: 'Nivel', key: 'academic_level.level_name', sortable: false },
    { title: 'Año lectivo', key: 'school_year' },
    { title: 'Estado', key: 'status', sortable: false },
    { title: 'Activo', key: 'is_active', sortable: false },
    { title: 'Acciones', key: 'actions', sortable: false },
];

const statusOptions = [
    { title: 'Todos', value: '' },
    { title: 'Borrador', value: 'draft' },
    { title: 'Pendiente de pago', value: 'pending_payment' },
    { title: 'Extemporánea', value: 'late_pending' },
    { title: 'Activa', value: 'active' },
    { title: 'Rechazada', value: 'rejected' },
    { title: 'Completada', value: 'completed' },
    { title: 'Cancelada', value: 'cancelled' },
];

const activeOptions = [
    { title: 'Todos', value: '' },
    { title: 'Activas', value: '1' },
    { title: 'Inactivas', value: '0' },
];

const studentOptions = computed(() => [
    { title: 'Todos', value: '' },
    ...props.students.map((s) => ({
        title: [s.first_name, s.last_name, s.second_last_name].filter(Boolean).join(' '),
        value: String(s.id),
    })),
]);

const levelOptions = computed(() => [
    { title: 'Todos', value: '' },
    ...props.academicLevels.map((l) => ({
        title: `${l.level_code} — ${l.level_name}`,
        value: String(l.id),
    })),
]);

const parishOptions = computed(() => [
    { title: 'Todas', value: '' },
    ...props.parishes.map((p) => ({ title: p.name, value: String(p.id) })),
]);

const statusLabels: Record<string, string> = {
    draft: 'Borrador',
    pending_payment: 'Pendiente de pago',
    late_pending: 'Extemporánea',
    active: 'Activa',
    rejected: 'Rechazada',
    cancelled: 'Cancelada',
    completed: 'Completada',
};

const studentName = (enrollment: Enrollment): string =>
    enrollment.student?.full_name ||
    [enrollment.student?.first_name, enrollment.student?.last_name].filter(Boolean).join(' ') ||
    '—';

const applyFilters = (pageNumber = 1): void => {
    router.get(
        route('enrollments.index'),
        {
            student_id: studentId.value || undefined,
            academic_level_id: levelId.value || undefined,
            parish_id: parishId.value || undefined,
            school_year: schoolYear.value || undefined,
            status: status.value || undefined,
            is_active: isActive.value === '' ? undefined : isActive.value,
            page: pageNumber > 1 ? pageNumber : undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

watch([studentId, levelId, parishId, schoolYear, status, isActive], () => applyFilters());

const onOptionsUpdate = (options: { page: number }): void => {
    if (options.page !== props.enrollments.current_page) {
        applyFilters(options.page);
    }
};

const deactivate = (enrollment: Enrollment): void => {
    if (!confirm('¿Desactivar esta inscripción?')) {
        return;
    }

    router.delete(route('enrollments.destroy', enrollment.id), { preserveScroll: true });
};
</script>

<template>
    <AppLayout title="Inscripciones">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Inscripciones</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Gestión de inscripciones por año lectivo
                </p>
            </div>
            <Link :href="route('enrollments.create')" class="text-decoration-none">
                <v-btn color="primary" prepend-icon="mdi-plus">Nueva inscripción</v-btn>
            </Link>
        </div>

        <v-card>
            <v-card-text class="d-flex flex-wrap ga-3">
                <v-text-field
                    v-model="schoolYear"
                    label="Año lectivo"
                    density="comfortable"
                    hide-details
                    style="min-width: 140px"
                />
                <v-select
                    v-model="studentId"
                    :items="studentOptions"
                    item-title="title"
                    item-value="value"
                    label="Estudiante"
                    density="comfortable"
                    hide-details
                    style="min-width: 200px"
                />
                <v-select
                    v-model="levelId"
                    :items="levelOptions"
                    item-title="title"
                    item-value="value"
                    label="Nivel"
                    density="comfortable"
                    hide-details
                    style="min-width: 180px"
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
                    v-model="status"
                    :items="statusOptions"
                    item-title="title"
                    item-value="value"
                    label="Estado"
                    density="comfortable"
                    hide-details
                    style="min-width: 150px"
                />
                <v-select
                    v-model="isActive"
                    :items="activeOptions"
                    item-title="title"
                    item-value="value"
                    label="Activo"
                    density="comfortable"
                    hide-details
                    style="min-width: 140px"
                />
            </v-card-text>

            <v-data-table-server
                :headers="headers"
                :items="enrollments.data"
                :items-length="enrollments.total"
                :items-per-page="enrollments.per_page"
                :page="enrollments.current_page"
                item-value="id"
                class="elevation-0"
                @update:options="onOptionsUpdate"
            >
                <template #item.student.full_name="{ item }">
                    {{ studentName(item) }}
                </template>

                <template #item.academic_level.level_name="{ item }">
                    {{ item.academic_level?.level_name || '—' }}
                </template>

                <template #item.status="{ item }">
                    {{ statusLabels[item.status] || item.status }}
                </template>

                <template #item.is_active="{ item }">
                    <v-chip
                        size="small"
                        :color="item.is_active ? 'success' : 'secondary'"
                        variant="tonal"
                    >
                        {{ item.is_active ? 'Sí' : 'No' }}
                    </v-chip>
                </template>

                <template #item.actions="{ item }">
                    <div class="d-flex ga-1">
                        <v-btn
                            icon="mdi-eye-outline"
                            size="small"
                            variant="text"
                            color="primary"
                            @click="router.visit(route('enrollments.show', item.id))"
                        />
                        <v-btn
                            icon="mdi-pencil-outline"
                            size="small"
                            variant="text"
                            color="primary"
                            @click="router.visit(route('enrollments.edit', item.id))"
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
                        No se encontraron inscripciones con los filtros actuales.
                    </div>
                </template>
            </v-data-table-server>
        </v-card>
    </AppLayout>
</template>
