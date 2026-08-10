<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps<{
    payment: {
        id: number;
        payment_month: number;
        payment_year: number;
        amount: number | string;
        status: string;
        due_date: string;
        paid_date?: string | null;
        payment_method?: string | null;
        student?: { first_name: string; last_name: string } | null;
        transaction?: { receipt_number?: string | null; id: number } | null;
    };
}>();
</script>

<template>
    <AppLayout title="Detalle mantenimiento">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <h1 class="text-h4 font-weight-bold text-primary mb-0">
                Mantenimiento {{ payment.payment_month }}/{{ payment.payment_year }}
            </h1>
            <Link :href="route('finance.maintenance.index')" class="text-decoration-none">
                <v-btn variant="tonal">Volver</v-btn>
            </Link>
        </div>
        <v-card max-width="640">
            <v-card-text>
                <v-list lines="two">
                    <v-list-item
                        title="Estudiante"
                        :subtitle="
                            payment.student
                                ? `${payment.student.first_name} ${payment.student.last_name}`
                                : '—'
                        "
                    />
                    <v-list-item title="Monto" :subtitle="`$${Number(payment.amount).toFixed(2)}`" />
                    <v-list-item title="Estado" :subtitle="payment.status" />
                    <v-list-item title="Vence" :subtitle="payment.due_date" />
                    <v-list-item title="Pagado" :subtitle="payment.paid_date || '—'" />
                    <v-list-item
                        title="Recibo"
                        :subtitle="payment.transaction?.receipt_number || '—'"
                    />
                </v-list>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
