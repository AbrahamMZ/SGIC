<script setup lang="ts">
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { ParishSummary } from '@/types';

interface ConceptOption {
    id: number;
    name: string;
    code: string;
    type: string;
    default_amount?: number | string | null;
    requires_student: boolean;
}

interface StudentOption {
    id: number;
    first_name: string;
    last_name: string;
    second_last_name?: string | null;
}

const props = defineProps<{
    concepts: ConceptOption[];
    students: StudentOption[];
    parishes: ParishSummary[];
    defaultParishId: number | null;
    paymentMethods: string[];
    types: string[];
    statuses: string[];
}>();

const form = useForm({
    parish_id: props.defaultParishId,
    concept_id: null as number | null,
    student_id: null as number | null,
    amount: null as number | null,
    type: 'income',
    payment_method: 'cash',
    payment_reference: '',
    description: '',
    transaction_date: new Date().toISOString().slice(0, 10),
    status: 'paid',
    notes: '',
});

const selectedConcept = computed(() => props.concepts.find((c) => c.id === form.concept_id));

watch(
    () => form.concept_id,
    () => {
        const concept = selectedConcept.value;
        if (!concept) {
            return;
        }
        form.type = concept.type;
        if (concept.default_amount != null) {
            form.amount = Number(concept.default_amount);
        }
    },
);

const studentItems = computed(() =>
    props.students.map((s) => ({
        title: [s.first_name, s.last_name, s.second_last_name].filter(Boolean).join(' '),
        value: s.id,
    })),
);

const submit = (): void => {
    form.post(route('finance.transactions.store'));
};
</script>

<template>
    <AppLayout title="Nueva transacción">
        <h1 class="text-h4 font-weight-bold text-primary mb-6">Registrar transacción</h1>
        <v-card max-width="720">
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-select
                        v-if="parishes.length"
                        v-model="form.parish_id"
                        :items="parishes"
                        item-title="name"
                        item-value="id"
                        label="Parroquia"
                        class="mb-3"
                        :error-messages="form.errors.parish_id"
                    />
                    <v-select
                        v-model="form.concept_id"
                        :items="concepts.map((c) => ({ title: `${c.code} — ${c.name}`, value: c.id }))"
                        label="Concepto"
                        class="mb-3"
                        :error-messages="form.errors.concept_id"
                    />
                    <v-select
                        v-if="selectedConcept?.requires_student"
                        v-model="form.student_id"
                        :items="studentItems"
                        label="Estudiante"
                        class="mb-3"
                        :error-messages="form.errors.student_id"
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
                        :error-messages="form.errors.payment_method"
                    />
                    <v-text-field
                        v-model="form.transaction_date"
                        label="Fecha"
                        type="date"
                        class="mb-3"
                        :error-messages="form.errors.transaction_date"
                    />
                    <v-textarea
                        v-model="form.description"
                        label="Descripción"
                        rows="2"
                        class="mb-4"
                        :error-messages="form.errors.description"
                    />
                    <div class="d-flex ga-3">
                        <v-btn type="submit" color="primary" :loading="form.processing">Registrar</v-btn>
                        <v-btn variant="text" :href="route('finance.transactions.index')" tag="a">Cancelar</v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
