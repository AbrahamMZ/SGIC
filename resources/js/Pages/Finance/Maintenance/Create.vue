<script setup lang="ts">
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface EnrollmentOption {
    id: number;
    school_year: string;
    status: string;
}

interface StudentOption {
    id: number;
    first_name: string;
    last_name: string;
    second_last_name?: string | null;
    parish_id: number;
    enrollments?: EnrollmentOption[];
}

const props = defineProps<{
    students: StudentOption[];
    defaultAmount: number;
    defaultMonth: number;
    defaultYear: number;
    paymentMethods: string[];
}>();

const form = useForm({
    student_id: null as number | null,
    enrollment_id: null as number | null,
    amount: props.defaultAmount,
    payment_month: props.defaultMonth,
    payment_year: props.defaultYear,
    payment_method: 'cash',
    mark_as_paid: true,
});

const studentItems = computed(() =>
    props.students.map((s) => ({
        title: [s.first_name, s.last_name, s.second_last_name].filter(Boolean).join(' '),
        value: s.id,
    })),
);

const enrollmentItems = computed(() => {
    const student = props.students.find((s) => s.id === form.student_id);
    return (student?.enrollments ?? []).map((e) => ({
        title: `${e.school_year} (${e.status})`,
        value: e.id,
    }));
});

watch(
    () => form.student_id,
    () => {
        const first = enrollmentItems.value[0];
        form.enrollment_id = first ? first.value : null;
    },
);

const submit = (): void => {
    form.post(route('finance.maintenance.store'));
};
</script>

<template>
    <AppLayout title="Registrar mantenimiento">
        <h1 class="text-h4 font-weight-bold text-primary mb-6">Registrar mantenimiento</h1>
        <v-card max-width="640">
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-select
                        v-model="form.student_id"
                        :items="studentItems"
                        label="Estudiante"
                        class="mb-3"
                        :error-messages="form.errors.student_id"
                    />
                    <v-select
                        v-model="form.enrollment_id"
                        :items="enrollmentItems"
                        label="Inscripción"
                        class="mb-3"
                        :error-messages="form.errors.enrollment_id"
                    />
                    <v-text-field
                        v-model.number="form.payment_month"
                        label="Mes"
                        type="number"
                        min="1"
                        max="12"
                        class="mb-3"
                        :error-messages="form.errors.payment_month"
                    />
                    <v-text-field
                        v-model.number="form.payment_year"
                        label="Año"
                        type="number"
                        class="mb-3"
                        :error-messages="form.errors.payment_year"
                    />
                    <v-text-field
                        v-model.number="form.amount"
                        label="Monto"
                        type="number"
                        step="0.01"
                        class="mb-3"
                        :error-messages="form.errors.amount"
                    />
                    <v-select
                        v-model="form.payment_method"
                        :items="paymentMethods"
                        label="Método de pago"
                        class="mb-3"
                    />
                    <v-switch v-model="form.mark_as_paid" label="Marcar como pagado" color="primary" class="mb-4" />
                    <div class="d-flex ga-3">
                        <v-btn type="submit" color="primary" :loading="form.processing">Guardar</v-btn>
                        <v-btn variant="text" :href="route('finance.maintenance.index')" tag="a">Cancelar</v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
