<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { AttendanceRecord } from '@/types';

const props = defineProps<{
    attendance: AttendanceRecord;
}>();

const form = useForm({
    justification_reason: '',
    justification_document: null as File | null,
});

const studentName = (): string => {
    const s = props.attendance.student;
    if (!s) {
        return '—';
    }

    return (
        s.full_name ||
        [s.first_name, s.last_name, s.second_last_name].filter(Boolean).join(' ')
    );
};

const submit = (): void => {
    form.post(route('attendance.justify.store', props.attendance.id), {
        forceFormData: true,
    });
};

const onFile = (files: File | File[] | null): void => {
    if (!files) {
        form.justification_document = null;
        return;
    }

    form.justification_document = Array.isArray(files) ? files[0] ?? null : files;
};
</script>

<template>
    <AppLayout title="Justificar ausencia">
        <div class="mb-6">
            <h1 class="text-h4 font-weight-bold text-primary mb-1">Justificar ausencia</h1>
            <p class="text-body-2 text-medium-emphasis mb-0">
                Registre el motivo y, si aplica, un comprobante (PDF o imagen).
            </p>
        </div>

        <v-card max-width="720">
            <v-card-text>
                <v-list density="compact" class="mb-4">
                    <v-list-item title="Estudiante" :subtitle="studentName()" />
                    <v-list-item
                        title="Evento"
                        :subtitle="attendance.event?.event_name ?? '—'"
                    />
                    <v-list-item
                        title="Fecha"
                        :subtitle="attendance.event?.event_date ?? '—'"
                    />
                    <v-list-item title="Estado actual" :subtitle="attendance.attendance_status" />
                </v-list>

                <v-textarea
                    v-model="form.justification_reason"
                    label="Motivo de justificación"
                    rows="4"
                    :error-messages="form.errors.justification_reason"
                    class="mb-3"
                />

                <v-file-input
                    label="Comprobante (opcional)"
                    accept=".pdf,.jpg,.jpeg,.png"
                    prepend-icon="mdi-paperclip"
                    show-size
                    :error-messages="form.errors.justification_document"
                    @update:model-value="onFile"
                />
            </v-card-text>
            <v-card-actions class="px-4 pb-4">
                <v-spacer />
                <v-btn variant="text" :href="route('attendance.index')">Cancelar</v-btn>
                <v-btn
                    color="primary"
                    :loading="form.processing"
                    :disabled="!form.justification_reason"
                    @click="submit"
                >
                    Justificar
                </v-btn>
            </v-card-actions>
        </v-card>
    </AppLayout>
</template>
