<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { ParishSummary } from '@/types';

const props = defineProps<{
    parishes: ParishSummary[];
    defaultParishId: number | null;
    defaultDate: string;
}>();

const form = useForm({
    parish_id: props.defaultParishId,
    register_date: props.defaultDate,
    opening_balance: 0,
    notes: '',
});

const submit = (): void => {
    form.post(route('finance.cash-registers.store'));
};
</script>

<template>
    <AppLayout title="Abrir caja">
        <h1 class="text-h4 font-weight-bold text-primary mb-6">Abrir caja del día</h1>
        <v-card max-width="560">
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
                    <v-text-field
                        v-model="form.register_date"
                        label="Fecha"
                        type="date"
                        class="mb-3"
                        :error-messages="form.errors.register_date"
                    />
                    <v-text-field
                        v-model.number="form.opening_balance"
                        label="Saldo inicial"
                        type="number"
                        step="0.01"
                        class="mb-3"
                        :error-messages="form.errors.opening_balance"
                    />
                    <v-textarea v-model="form.notes" label="Notas" rows="2" class="mb-4" />
                    <div class="d-flex ga-3">
                        <v-btn type="submit" color="primary" :loading="form.processing">Abrir</v-btn>
                        <v-btn variant="text" :href="route('finance.cash-registers.index')" tag="a">Cancelar</v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
