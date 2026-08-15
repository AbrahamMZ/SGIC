<script setup lang="ts">
import { computed } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface RosterEnrollment {
    id: number;
    student?: { first_name: string; last_name: string; second_last_name?: string | null } | null;
}

interface CatechistRow {
    id: number;
    role: string;
    user?: { id: number; name: string; last_name: string } | null;
}

interface GroupShow {
    id: number;
    name: string;
    max_capacity: number;
    is_active: boolean;
    parish?: { name: string } | null;
    school_year?: { name: string } | null;
    academic_level?: { level_name: string; level_code: string } | null;
    catechists?: CatechistRow[];
    enrollments?: RosterEnrollment[];
}

const props = defineProps<{
    group: GroupShow;
    unassignedEnrollments: RosterEnrollment[];
    catechists: { id: number; name: string; last_name: string }[];
    canAssign: boolean;
    canManage: boolean;
}>();

const studentForm = useForm({ enrollment_id: null as number | null });
const catechistForm = useForm({
    user_id: null as number | null,
    role: 'auxiliar',
    replace_titular: true,
});

const studentOptions = computed(() =>
    props.unassignedEnrollments.map((enrollment) => ({
        title: studentName(enrollment),
        value: enrollment.id,
    })),
);

const catechistOptions = computed(() =>
    props.catechists.map((c) => ({ title: `${c.name} ${c.last_name}`, value: c.id })),
);

const studentName = (enrollment: RosterEnrollment): string =>
    [enrollment.student?.first_name, enrollment.student?.last_name, enrollment.student?.second_last_name]
        .filter(Boolean)
        .join(' ') || `Inscripción ${enrollment.id}`;

const assignStudent = (): void => {
    studentForm.post(route('groups.students.store', props.group.id), { preserveScroll: true });
};

const assignCatechist = (): void => {
    catechistForm.post(route('groups.catechists.store', props.group.id), { preserveScroll: true });
};

const deactivate = (): void => {
    if (!confirm('¿Desactivar este grupo?')) {
        return;
    }

    router.delete(route('groups.destroy', props.group.id));
};
</script>

<template>
    <AppLayout title="Grupo">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">{{ group.name }}</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    {{ group.academic_level?.level_name }} · {{ group.school_year?.name }} · cupo
                    {{ group.enrollments?.length ?? 0 }}/{{ group.max_capacity }}
                </p>
            </div>
            <div class="d-flex ga-2">
                <Link :href="route('groups.index')" class="text-decoration-none">
                    <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
                </Link>
                <v-btn
                    v-if="canManage && group.is_active"
                    color="warning"
                    variant="tonal"
                    @click="deactivate"
                >
                    Desactivar
                </v-btn>
            </div>
        </div>

        <v-row>
            <v-col cols="12" md="6">
                <v-card class="mb-4">
                    <v-card-title>Lista del grupo</v-card-title>
                    <v-card-text>
                        <v-list>
                            <v-list-item
                                v-for="enrollment in group.enrollments"
                                :key="enrollment.id"
                                :title="studentName(enrollment)"
                            />
                            <v-list-item v-if="!group.enrollments?.length" title="Sin estudiantes asignados" />
                        </v-list>
                        <v-form v-if="canAssign" class="mt-4" @submit.prevent="assignStudent">
                            <v-select
                                v-model="studentForm.enrollment_id"
                                :items="studentOptions"
                                item-title="title"
                                item-value="value"
                                label="Inscripción activa sin grupo"
                                :error-messages="studentForm.errors.enrollment_id"
                            />
                            <v-btn type="submit" color="primary" :loading="studentForm.processing" :disabled="!studentForm.enrollment_id">
                                Asignar estudiante
                            </v-btn>
                        </v-form>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="6">
                <v-card>
                    <v-card-title>Catequistas</v-card-title>
                    <v-card-text>
                        <v-list>
                            <v-list-item
                                v-for="row in group.catechists"
                                :key="row.id"
                                :title="`${row.user?.name ?? ''} ${row.user?.last_name ?? ''}`"
                                :subtitle="row.role === 'titular' ? 'Titular' : 'Auxiliar'"
                            />
                        </v-list>
                        <v-form v-if="canAssign" class="mt-4" @submit.prevent="assignCatechist">
                            <v-select
                                v-model="catechistForm.user_id"
                                :items="catechistOptions"
                                item-title="title"
                                item-value="value"
                                label="Catequista"
                                :error-messages="catechistForm.errors.user_id"
                            />
                            <v-select
                                v-model="catechistForm.role"
                                :items="[{ title: 'Titular', value: 'titular' }, { title: 'Auxiliar', value: 'auxiliar' }]"
                                item-title="title"
                                item-value="value"
                                label="Rol"
                            />
                            <v-btn type="submit" color="primary" class="mt-2" :loading="catechistForm.processing">
                                Asignar catequista
                            </v-btn>
                        </v-form>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>
    </AppLayout>
</template>
