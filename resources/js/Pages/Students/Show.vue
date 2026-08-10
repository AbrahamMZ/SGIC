<script setup lang="ts">
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Student } from '@/types';

const props = defineProps<{
    student: Student;
}>();

const displayName = computed(
    () =>
        props.student.full_name ||
        [props.student.first_name, props.student.last_name, props.student.second_last_name]
            .filter(Boolean)
            .join(' '),
);

const formatDate = (value?: string | null): string => {
    if (!value) {
        return '—';
    }

    return value.slice(0, 10);
};

const deactivate = (): void => {
    if (!confirm(`¿Desactivar a ${displayName.value}?`)) {
        return;
    }

    router.delete(route('students.destroy', props.student.id));
};
</script>

<template>
    <AppLayout title="Detalle de estudiante">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">{{ displayName }}</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    {{ student.parish?.name || 'Sin parroquia' }}
                </p>
            </div>
            <div class="d-flex flex-wrap ga-2">
                <Link :href="route('students.index')" class="text-decoration-none">
                    <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
                </Link>
                <Link :href="route('students.edit', student.id)" class="text-decoration-none">
                    <v-btn color="primary" prepend-icon="mdi-pencil">Editar</v-btn>
                </Link>
                <v-btn
                    v-if="student.is_active"
                    color="warning"
                    variant="tonal"
                    prepend-icon="mdi-account-off-outline"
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
                        <v-chip :color="student.is_active ? 'success' : 'secondary'" variant="tonal">
                            {{ student.is_active ? 'Activo' : 'Inactivo' }}
                        </v-chip>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="4">
                <v-card class="mb-4">
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis text-uppercase mb-2">Edad</div>
                        <div class="text-h4 font-weight-bold text-primary">{{ student.age ?? '—' }}</div>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="4">
                <v-card class="mb-4">
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis text-uppercase mb-2">Bautizado</div>
                        <v-chip :color="student.is_baptized ? 'info' : 'secondary'" variant="tonal">
                            {{ student.is_baptized ? 'Sí' : 'No' }}
                        </v-chip>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>

        <v-card class="mb-4">
            <v-card-title>Información personal</v-card-title>
            <v-card-text>
                <v-list lines="two">
                    <v-list-item
                        title="Género"
                        :subtitle="student.gender === 'M' ? 'Masculino' : student.gender === 'F' ? 'Femenino' : student.gender"
                        prepend-icon="mdi-gender-male-female"
                    />
                    <v-list-item
                        title="Fecha de nacimiento"
                        :subtitle="formatDate(student.date_of_birth)"
                        prepend-icon="mdi-cake-variant-outline"
                    />
                    <v-list-item
                        title="Teléfono"
                        :subtitle="student.phone || 'Sin teléfono'"
                        prepend-icon="mdi-phone-outline"
                    />
                    <v-list-item
                        title="Correo"
                        :subtitle="student.email || 'Sin correo'"
                        prepend-icon="mdi-email-outline"
                    />
                    <v-list-item
                        title="Dirección"
                        :subtitle="student.address || 'Sin dirección'"
                        prepend-icon="mdi-map-marker-outline"
                    />
                </v-list>
            </v-card-text>
        </v-card>

        <v-card class="mb-4">
            <v-card-title>Contactos familiares</v-card-title>
            <v-card-text>
                <div v-if="!student.family_contacts?.length" class="text-medium-emphasis">
                    Sin contactos registrados.
                </div>
                <v-table v-else>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Parentesco</th>
                            <th>Teléfono</th>
                            <th>Principal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="contact in student.family_contacts" :key="contact.id">
                            <td>{{ contact.first_name }} {{ contact.last_name }}</td>
                            <td>{{ contact.relationship_type }}</td>
                            <td>{{ contact.phone }}</td>
                            <td>{{ contact.is_primary_contact ? 'Sí' : 'No' }}</td>
                        </tr>
                    </tbody>
                </v-table>
            </v-card-text>
        </v-card>

        <v-card>
            <v-card-title>Inscripciones</v-card-title>
            <v-card-text>
                <div v-if="!student.enrollments?.length" class="text-medium-emphasis">
                    Sin inscripciones.
                </div>
                <v-table v-else>
                    <thead>
                        <tr>
                            <th>Año lectivo</th>
                            <th>Nivel</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="enrollment in student.enrollments" :key="enrollment.id">
                            <td>{{ enrollment.school_year }}</td>
                            <td>
                                {{ enrollment.academic_level?.level_name || '—' }}
                            </td>
                            <td>{{ enrollment.status }}</td>
                        </tr>
                    </tbody>
                </v-table>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
