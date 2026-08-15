<script setup lang="ts">
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Enrollment } from '@/types';

const props = defineProps<{
    enrollment: Enrollment;
    canPayCash?: boolean;
    canAuthorizeLate?: boolean;
}>();

const studentName = computed(
    () =>
        props.enrollment.student?.full_name ||
        [props.enrollment.student?.first_name, props.enrollment.student?.last_name]
            .filter(Boolean)
            .join(' ') ||
        'Estudiante',
);

const statusLabels: Record<string, string> = {
    draft: 'Borrador',
    pending_payment: 'Pendiente de pago',
    late_pending: 'Extemporánea pendiente',
    active: 'Activa',
    rejected: 'Rechazada',
    cancelled: 'Cancelada',
    completed: 'Completada',
};

const formatDate = (value?: string | null): string => (value ? value.slice(0, 10) : '—');

const authorizeLate = (): void => {
    if (!confirm('¿Autorizar esta inscripción extemporánea?')) {
        return;
    }

    router.post(route('enrollments.authorize-late', props.enrollment.id));
};

const payCash = (): void => {
    if (!confirm('¿Registrar el pago de inscripción en caja y activar la inscripción?')) {
        return;
    }

    router.post(route('enrollments.pay.cash', props.enrollment.id));
};

const payOnline = (): void => {
    router.post(route('enrollments.pay.online', props.enrollment.id));
};

const deactivate = (): void => {
    if (!confirm('¿Desactivar esta inscripción?')) {
        return;
    }

    router.delete(route('enrollments.destroy', props.enrollment.id));
};
</script>

<template>
    <AppLayout title="Detalle de inscripción">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">{{ studentName }}</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    {{ enrollment.school_year }} · {{ enrollment.academic_level?.level_name || 'Sin nivel' }}
                </p>
            </div>
            <div class="d-flex flex-wrap ga-2">
                <Link :href="route('enrollments.index')" class="text-decoration-none">
                    <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
                </Link>
                <Link :href="route('enrollments.edit', enrollment.id)" class="text-decoration-none">
                    <v-btn color="primary" prepend-icon="mdi-pencil">Editar</v-btn>
                </Link>
                <v-btn
                    v-if="canAuthorizeLate && enrollment.status === 'late_pending'"
                    color="warning"
                    prepend-icon="mdi-shield-check-outline"
                    @click="authorizeLate"
                >
                    Autorizar extemporánea
                </v-btn>
                <v-btn
                    v-if="canPayCash && enrollment.status === 'pending_payment'"
                    color="success"
                    prepend-icon="mdi-cash-register"
                    @click="payCash"
                >
                    Cobrar en caja
                </v-btn>
                <v-btn
                    v-if="enrollment.status === 'pending_payment'"
                    color="primary"
                    variant="tonal"
                    prepend-icon="mdi-credit-card-outline"
                    @click="payOnline"
                >
                    Pago en línea
                </v-btn>
                <v-btn
                    v-if="enrollment.is_active"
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
                        <v-chip color="primary" variant="tonal">
                            {{ statusLabels[enrollment.status] || enrollment.status }}
                        </v-chip>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="4">
                <v-card class="mb-4">
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis text-uppercase mb-2">Activo</div>
                        <v-chip :color="enrollment.is_active ? 'success' : 'secondary'" variant="tonal">
                            {{ enrollment.is_active ? 'Sí' : 'No' }}
                        </v-chip>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="4">
                <v-card class="mb-4">
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis text-uppercase mb-2">Parroquia</div>
                        <div class="text-body-1 font-weight-medium">
                            {{ enrollment.parish?.name || '—' }}
                        </div>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>

        <v-card>
            <v-card-title>Detalle</v-card-title>
            <v-card-text>
                <v-list lines="two">
                    <v-list-item
                        title="Fecha de inscripción"
                        :subtitle="formatDate(enrollment.enrollment_date)"
                        prepend-icon="mdi-calendar"
                    />
                    <v-list-item
                        title="Nivel académico"
                        :subtitle="enrollment.academic_level
                            ? `${enrollment.academic_level.level_code} — ${enrollment.academic_level.level_name}`
                            : '—'"
                        prepend-icon="mdi-school-outline"
                    />
                    <v-list-item
                        title="Observación"
                        :subtitle="enrollment.observation || 'Sin observación'"
                        prepend-icon="mdi-note-text-outline"
                    />
                </v-list>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
