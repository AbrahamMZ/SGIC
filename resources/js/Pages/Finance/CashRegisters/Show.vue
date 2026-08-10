<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps<{
    register: {
        id: number;
        register_date: string;
        opening_balance: number | string;
        total_income: number | string;
        total_expense: number | string;
        expected_balance: number | string;
        actual_balance?: number | string | null;
        balance_difference?: number | string | null;
        variance_reason?: string | null;
        is_closed: boolean;
        user?: { name: string; last_name: string } | null;
    };
    dayTransactions: Array<{
        id: number;
        amount: number | string;
        type: string;
        receipt_number?: string | null;
        concept?: { name: string } | null;
    }>;
    maxVariance: number;
}>();

const form = useForm({
    actual_balance: Number(props.register.opening_balance),
    variance_reason: '',
    notes: '',
});

const closeRegister = (): void => {
    form.post(route('finance.cash-registers.close', props.register.id));
};
</script>

<template>
    <AppLayout title="Detalle de caja">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <h1 class="text-h4 font-weight-bold text-primary mb-0">Caja {{ register.register_date }}</h1>
            <Link :href="route('finance.cash-registers.index')" class="text-decoration-none">
                <v-btn variant="tonal">Volver</v-btn>
            </Link>
        </div>

        <v-row>
            <v-col cols="12" md="6">
                <v-card class="mb-4">
                    <v-card-title>Resumen</v-card-title>
                    <v-card-text>
                        <p>Apertura: ${{ Number(register.opening_balance).toFixed(2) }}</p>
                        <p>Ingresos: ${{ Number(register.total_income).toFixed(2) }}</p>
                        <p>Gastos: ${{ Number(register.total_expense).toFixed(2) }}</p>
                        <p>Esperado: ${{ Number(register.expected_balance).toFixed(2) }}</p>
                        <p v-if="register.is_closed">
                            Real: ${{ Number(register.actual_balance ?? 0).toFixed(2) }}
                        </p>
                        <p v-if="register.is_closed">
                            Diferencia: ${{ Number(register.balance_difference ?? 0).toFixed(2) }}
                        </p>
                        <v-chip :color="register.is_closed ? 'success' : 'info'" variant="tonal" size="small">
                            {{ register.is_closed ? 'Cerrada' : 'Abierta' }}
                        </v-chip>
                    </v-card-text>
                </v-card>

                <v-card v-if="!register.is_closed">
                    <v-card-title>Cerrar caja</v-card-title>
                    <v-card-text>
                        <v-form @submit.prevent="closeRegister">
                            <v-text-field
                                v-model.number="form.actual_balance"
                                label="Saldo real contado"
                                type="number"
                                step="0.01"
                                class="mb-3"
                                :error-messages="form.errors.actual_balance"
                            />
                            <v-textarea
                                v-model="form.variance_reason"
                                :label="`Motivo si diferencia > $${Number(maxVariance).toFixed(2)}`"
                                rows="2"
                                class="mb-3"
                                :error-messages="form.errors.variance_reason"
                            />
                            <v-btn type="submit" color="primary" :loading="form.processing">Cerrar caja</v-btn>
                        </v-form>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="6">
                <v-card>
                    <v-card-title>Transacciones del día</v-card-title>
                    <v-list>
                        <v-list-item
                            v-for="tx in dayTransactions"
                            :key="tx.id"
                            :title="tx.concept?.name ?? tx.receipt_number ?? `#${tx.id}`"
                            :subtitle="`${tx.type} — $${Number(tx.amount).toFixed(2)}`"
                        />
                        <v-list-item v-if="dayTransactions.length === 0" title="Sin transacciones" />
                    </v-list>
                </v-card>
            </v-col>
        </v-row>
    </AppLayout>
</template>
