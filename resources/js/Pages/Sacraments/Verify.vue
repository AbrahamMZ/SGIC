<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';

const props = defineProps<{
    folio: string | null;
    code: string | null;
    is_valid: boolean;
    message: string | null;
    certificate: {
        certificate_folio: string;
        certificate_type_label?: string;
        issue_date?: string | null;
        student_name?: string;
        parish_name?: string | null;
        sacrament_date?: string | null;
        is_cancelled: boolean;
    } | null;
}>();

const form = useForm({
    folio: props.folio ?? '',
    code: props.code ?? '',
});

const submit = (): void => {
    form.get(route('certificates.verify'), { preserveState: true });
};
</script>

<template>
    <GuestLayout title="Verificar certificado">
        <v-card max-width="520" width="100%" class="pa-2">
            <v-card-title class="text-h5 text-primary">Verificación de certificado</v-card-title>
            <v-card-subtitle>Consulta pública por folio o código</v-card-subtitle>
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-text-field
                        v-model="form.folio"
                        label="Folio"
                        class="mb-2"
                    />
                    <v-text-field
                        v-model="form.code"
                        label="Código de verificación"
                        class="mb-4"
                    />
                    <v-btn color="primary" type="submit" block :loading="form.processing">
                        Verificar
                    </v-btn>
                </v-form>

                <v-alert
                    v-if="message || certificate"
                    class="mt-4"
                    :type="is_valid ? 'success' : 'warning'"
                    variant="tonal"
                >
                    <div v-if="message">{{ message }}</div>
                    <div v-if="certificate" class="mt-2">
                        <div><strong>Folio:</strong> {{ certificate.certificate_folio }}</div>
                        <div><strong>Tipo:</strong> {{ certificate.certificate_type_label }}</div>
                        <div><strong>Estudiante:</strong> {{ certificate.student_name }}</div>
                        <div><strong>Parroquia:</strong> {{ certificate.parish_name }}</div>
                        <div><strong>Fecha sacramento:</strong> {{ certificate.sacrament_date }}</div>
                        <div><strong>Válido:</strong> {{ is_valid ? 'Sí' : 'No' }}</div>
                    </div>
                </v-alert>
            </v-card-text>
        </v-card>
    </GuestLayout>
</template>
