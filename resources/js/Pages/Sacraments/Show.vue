<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface CertificateRow {
    id: number;
    certificate_folio: string;
    verification_code: string;
    is_cancelled: boolean;
    issue_date?: string | null;
}

interface SacramentDetail {
    id: number;
    sacrament_type: string;
    sacrament_type_label?: string;
    sacrament_date: string;
    church_name?: string | null;
    minister_name?: string | null;
    minister_title?: string | null;
    godfather_name?: string | null;
    godmother_name?: string | null;
    notes?: string | null;
    is_verified: boolean;
    certificate_number?: string | null;
    student?: { first_name: string; last_name: string; second_last_name?: string | null; date_of_birth?: string } | null;
    parish?: { name: string } | null;
    active_certificate?: CertificateRow | null;
    certificates?: CertificateRow[];
}

const props = defineProps<{
    sacrament: SacramentDetail;
}>();

const generateForm = useForm({});

const generateCertificate = (): void => {
    generateForm.post(route('sacraments.certificate.generate', props.sacrament.id));
};
</script>

<template>
    <AppLayout title="Detalle de sacramento">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">
                    {{ sacrament.sacrament_type_label ?? sacrament.sacrament_type }}
                </h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    {{ sacrament.student?.first_name }} {{ sacrament.student?.last_name }}
                    · {{ sacrament.parish?.name }}
                    · {{ sacrament.sacrament_date }}
                </p>
            </div>
            <div class="d-flex ga-2">
                <v-btn
                    color="primary"
                    variant="tonal"
                    prepend-icon="mdi-file-pdf-box"
                    :loading="generateForm.processing"
                    @click="generateCertificate"
                >
                    Generar PDF
                </v-btn>
                <v-btn
                    color="primary"
                    prepend-icon="mdi-download"
                    :href="route('sacraments.certificate.download', sacrament.id)"
                >
                    Descargar PDF
                </v-btn>
            </div>
        </div>

        <v-row class="mb-4">
            <v-col cols="12" md="6">
                <v-card>
                    <v-card-title>Datos</v-card-title>
                    <v-card-text>
                        <div>Iglesia: {{ sacrament.church_name || '—' }}</div>
                        <div>
                            Ministro:
                            {{ [sacrament.minister_title, sacrament.minister_name].filter(Boolean).join(' ') || '—' }}
                        </div>
                        <div>Padrino: {{ sacrament.godfather_name || '—' }}</div>
                        <div>Madrina: {{ sacrament.godmother_name || '—' }}</div>
                        <div>Verificado: {{ sacrament.is_verified ? 'Sí' : 'No' }}</div>
                        <div v-if="sacrament.notes" class="mt-2">Notas: {{ sacrament.notes }}</div>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="6">
                <v-card>
                    <v-card-title>Certificado activo</v-card-title>
                    <v-card-text v-if="sacrament.active_certificate">
                        <div>Folio: {{ sacrament.active_certificate.certificate_folio }}</div>
                        <div>Código: {{ sacrament.active_certificate.verification_code }}</div>
                        <div class="mt-3">
                            <Link
                                :href="route('certificates.verify', {
                                    folio: sacrament.active_certificate.certificate_folio,
                                    code: sacrament.active_certificate.verification_code,
                                })"
                                class="text-decoration-none"
                            >
                                <v-btn variant="text" color="primary" prepend-icon="mdi-shield-check">
                                    Verificación pública
                                </v-btn>
                            </Link>
                        </div>
                    </v-card-text>
                    <v-card-text v-else>
                        Aún no hay certificado activo.
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>

        <v-alert type="info" variant="tonal" class="mb-4">
            Los sacramentos no se eliminan; solo se corrigen (Derecho Canónico).
        </v-alert>

        <Link :href="route('sacraments.index')" class="text-decoration-none">
            <v-btn variant="text" prepend-icon="mdi-arrow-left">Volver</v-btn>
        </Link>
    </AppLayout>
</template>
