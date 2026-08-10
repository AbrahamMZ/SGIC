<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps<{
    transaction: {
        id: number;
        receipt_number?: string | null;
        amount: number | string;
        type: string;
        status: string;
        payment_method?: string | null;
        transaction_date: string;
        description?: string | null;
        notes?: string | null;
        concept?: { name: string; code: string } | null;
        student?: { first_name: string; last_name: string; second_last_name?: string | null } | null;
        recorder?: { name: string; last_name: string } | null;
        parish?: { name: string } | null;
    };
}>();
</script>

<template>
    <AppLayout title="Detalle de transacción">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <h1 class="text-h4 font-weight-bold text-primary mb-0">
                Recibo {{ transaction.receipt_number ?? transaction.id }}
            </h1>
            <Link :href="route('finance.transactions.index')" class="text-decoration-none">
                <v-btn variant="tonal">Volver</v-btn>
            </Link>
        </div>

        <v-card max-width="720">
            <v-card-text>
                <v-list lines="two">
                    <v-list-item title="Concepto" :subtitle="transaction.concept?.name ?? '—'" />
                    <v-list-item title="Monto" :subtitle="`$${Number(transaction.amount).toFixed(2)}`" />
                    <v-list-item title="Tipo" :subtitle="transaction.type === 'income' ? 'Ingreso' : 'Gasto'" />
                    <v-list-item title="Estado" :subtitle="transaction.status" />
                    <v-list-item title="Fecha" :subtitle="transaction.transaction_date" />
                    <v-list-item title="Método" :subtitle="transaction.payment_method ?? '—'" />
                    <v-list-item
                        title="Estudiante"
                        :subtitle="
                            transaction.student
                                ? [transaction.student.first_name, transaction.student.last_name].join(' ')
                                : '—'
                        "
                    />
                    <v-list-item
                        title="Registró"
                        :subtitle="
                            transaction.recorder
                                ? `${transaction.recorder.name} ${transaction.recorder.last_name}`
                                : '—'
                        "
                    />
                    <v-list-item title="Descripción" :subtitle="transaction.description || '—'" />
                </v-list>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
