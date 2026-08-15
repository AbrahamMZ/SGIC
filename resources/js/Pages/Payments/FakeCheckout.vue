<script setup lang="ts">
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface FakeIntent {
    id: number;
    amount: number | string;
    status: string;
    external_id: string;
    enrollment?: {
        id: number;
        school_year: string;
        student?: {
            first_name: string;
            last_name: string;
        } | null;
        academic_level?: {
            level_name: string;
        } | null;
    } | null;
}

const props = defineProps<{
    intent: FakeIntent;
}>();

const studentName = computed(() => {
    const student = props.intent.enrollment?.student;
    if (!student) {
        return 'Estudiante';
    }

    return `${student.first_name} ${student.last_name}`;
});

const confirmPayment = (): void => {
    if (!confirm('¿Simular el pago en línea y activar la inscripción?')) {
        return;
    }

    router.post(route('payments.fake.confirm', props.intent.id));
};
</script>

<template>
    <AppLayout title="Pago en línea (prueba)">
        <v-card max-width="640">
            <v-card-title>Sandbox de pago</v-card-title>
            <v-card-text>
                <p class="text-body-2 text-medium-emphasis mb-4">
                    Este checkout es de prueba. No se cobra dinero real.
                </p>
                <v-list>
                    <v-list-item title="Estudiante" :subtitle="studentName" />
                    <v-list-item
                        title="Año lectivo"
                        :subtitle="intent.enrollment?.school_year || '—'"
                    />
                    <v-list-item
                        title="Nivel"
                        :subtitle="intent.enrollment?.academic_level?.level_name || '—'"
                    />
                    <v-list-item title="Monto" :subtitle="`$${intent.amount}`" />
                    <v-list-item title="Referencia" :subtitle="intent.external_id" />
                    <v-list-item title="Estado" :subtitle="intent.status" />
                </v-list>
            </v-card-text>
            <v-card-actions>
                <Link
                    v-if="intent.enrollment"
                    :href="route('enrollments.show', intent.enrollment.id)"
                    class="text-decoration-none"
                >
                    <v-btn variant="text">Cancelar</v-btn>
                </Link>
                <v-spacer />
                <v-btn
                    v-if="intent.status === 'pending'"
                    color="success"
                    prepend-icon="mdi-credit-card-check-outline"
                    @click="confirmPayment"
                >
                    Simular pago
                </v-btn>
            </v-card-actions>
        </v-card>
    </AppLayout>
</template>
