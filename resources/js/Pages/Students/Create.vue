<script setup lang="ts">
import { computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { FamilyContact, ParishSummary, StudentDocument } from '@/types';

const props = defineProps<{
    parishes: ParishSummary[];
    defaultParishId: number | null;
}>();

const emptyContact = (): FamilyContact => ({
    relationship_type: 'padre',
    first_name: '',
    last_name: '',
    phone: '',
    email: '',
    address: '',
    occupation: '',
    is_emergency_contact: true,
    is_primary_contact: true,
    is_active: true,
});

const emptyDocument = (): StudentDocument => ({
    document_type: '',
    document_number: '',
    issue_date: '',
    expiry_date: '',
    issuing_entity: '',
    observation: '',
    is_valid: true,
    is_active: true,
});

const form = useForm({
    parish_id: props.defaultParishId,
    first_name: '',
    last_name: '',
    second_last_name: '',
    date_of_birth: '',
    gender: 'M' as 'M' | 'F',
    address: '',
    phone: '',
    email: '',
    baptism_certificate_number: '',
    baptism_date: '',
    baptism_parish: '',
    first_communion_date: '',
    confirmation_date: '',
    is_baptized: false,
    is_active: true,
    family_contacts: [emptyContact()] as FamilyContact[],
    documents: [] as StudentDocument[],
});

const parishOptions = computed(() =>
    props.parishes.map((parish) => ({ title: parish.name, value: parish.id })),
);

const genderOptions = [
    { title: 'Masculino', value: 'M' },
    { title: 'Femenino', value: 'F' },
];

const relationshipOptions = [
    { title: 'Padre', value: 'padre' },
    { title: 'Madre', value: 'madre' },
    { title: 'Tutor', value: 'tutor' },
    { title: 'Abuelo/a', value: 'abuelo' },
    { title: 'Otro', value: 'otro' },
];

const addContact = (): void => {
    form.family_contacts.push({
        ...emptyContact(),
        is_primary_contact: false,
        is_emergency_contact: false,
    });
};

const removeContact = (index: number): void => {
    if (form.family_contacts.length <= 1) {
        return;
    }
    form.family_contacts.splice(index, 1);
};

const addDocument = (): void => {
    form.documents.push(emptyDocument());
};

const removeDocument = (index: number): void => {
    form.documents.splice(index, 1);
};

const submit = (): void => {
    form.post(route('students.store'));
};
</script>

<template>
    <AppLayout title="Nuevo estudiante">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Nuevo estudiante</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Registra datos personales, contactos y documentos
                </p>
            </div>
            <Link :href="route('students.index')" class="text-decoration-none">
                <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
            </Link>
        </div>

        <v-form @submit.prevent="submit">
            <v-card class="mb-4">
                <v-card-title>Datos personales</v-card-title>
                <v-card-text>
                    <v-row>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.parish_id"
                                :items="parishOptions"
                                item-title="title"
                                item-value="value"
                                label="Parroquia"
                                :error-messages="form.errors.parish_id"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.gender"
                                :items="genderOptions"
                                item-title="title"
                                item-value="value"
                                label="Género"
                                :error-messages="form.errors.gender"
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model="form.first_name"
                                label="Nombre"
                                :error-messages="form.errors.first_name"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model="form.last_name"
                                label="Apellido paterno"
                                :error-messages="form.errors.last_name"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model="form.second_last_name"
                                label="Apellido materno"
                                :error-messages="form.errors.second_last_name"
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model="form.date_of_birth"
                                label="Fecha de nacimiento"
                                type="date"
                                :error-messages="form.errors.date_of_birth"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model="form.phone"
                                label="Teléfono"
                                :error-messages="form.errors.phone"
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model="form.email"
                                label="Correo"
                                type="email"
                                :error-messages="form.errors.email"
                            />
                        </v-col>
                        <v-col cols="12">
                            <v-textarea
                                v-model="form.address"
                                label="Dirección"
                                rows="2"
                                :error-messages="form.errors.address"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-switch
                                v-model="form.is_baptized"
                                label="Bautizado"
                                color="primary"
                                :error-messages="form.errors.is_baptized"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-switch
                                v-model="form.is_active"
                                label="Estudiante activo"
                                color="primary"
                                :error-messages="form.errors.is_active"
                            />
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>

            <v-card class="mb-4">
                <v-card-title>Datos sacramentales</v-card-title>
                <v-card-text>
                    <v-row>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model="form.baptism_certificate_number"
                                label="No. certificado de bautismo"
                                :error-messages="form.errors.baptism_certificate_number"
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model="form.baptism_date"
                                label="Fecha de bautismo"
                                type="date"
                                :error-messages="form.errors.baptism_date"
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model="form.baptism_parish"
                                label="Parroquia de bautismo"
                                :error-messages="form.errors.baptism_parish"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.first_communion_date"
                                label="Fecha primera comunión"
                                type="date"
                                :error-messages="form.errors.first_communion_date"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.confirmation_date"
                                label="Fecha confirmación"
                                type="date"
                                :error-messages="form.errors.confirmation_date"
                            />
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>

            <v-card class="mb-4">
                <v-card-title class="d-flex align-center justify-space-between">
                    <span>Contactos familiares</span>
                    <v-btn size="small" variant="tonal" prepend-icon="mdi-plus" @click="addContact">
                        Agregar
                    </v-btn>
                </v-card-title>
                <v-card-text>
                    <div
                        v-for="(contact, index) in form.family_contacts"
                        :key="index"
                        class="mb-6 pa-4 rounded-lg"
                        style="background: #f8fafc"
                    >
                        <div class="d-flex justify-space-between align-center mb-3">
                            <div class="text-subtitle-2">Contacto {{ index + 1 }}</div>
                            <v-btn
                                v-if="form.family_contacts.length > 1"
                                icon="mdi-delete-outline"
                                size="small"
                                variant="text"
                                color="error"
                                @click="removeContact(index)"
                            />
                        </div>
                        <v-row>
                            <v-col cols="12" md="4">
                                <v-select
                                    v-model="contact.relationship_type"
                                    :items="relationshipOptions"
                                    item-title="title"
                                    item-value="value"
                                    label="Parentesco"
                                    :error-messages="form.errors[`family_contacts.${index}.relationship_type`]"
                                />
                            </v-col>
                            <v-col cols="12" md="4">
                                <v-text-field
                                    v-model="contact.first_name"
                                    label="Nombre"
                                    :error-messages="form.errors[`family_contacts.${index}.first_name`]"
                                />
                            </v-col>
                            <v-col cols="12" md="4">
                                <v-text-field
                                    v-model="contact.last_name"
                                    label="Apellido"
                                    :error-messages="form.errors[`family_contacts.${index}.last_name`]"
                                />
                            </v-col>
                            <v-col cols="12" md="4">
                                <v-text-field
                                    v-model="contact.phone"
                                    label="Teléfono"
                                    :error-messages="form.errors[`family_contacts.${index}.phone`]"
                                />
                            </v-col>
                            <v-col cols="12" md="4">
                                <v-text-field
                                    v-model="contact.email"
                                    label="Correo"
                                    type="email"
                                    :error-messages="form.errors[`family_contacts.${index}.email`]"
                                />
                            </v-col>
                            <v-col cols="12" md="4">
                                <v-text-field
                                    v-model="contact.occupation"
                                    label="Ocupación"
                                    :error-messages="form.errors[`family_contacts.${index}.occupation`]"
                                />
                            </v-col>
                            <v-col cols="12" md="6">
                                <v-switch
                                    v-model="contact.is_primary_contact"
                                    label="Contacto principal"
                                    color="primary"
                                    hide-details
                                />
                            </v-col>
                            <v-col cols="12" md="6">
                                <v-switch
                                    v-model="contact.is_emergency_contact"
                                    label="Contacto de emergencia"
                                    color="primary"
                                    hide-details
                                />
                            </v-col>
                        </v-row>
                    </div>
                    <div
                        v-if="form.errors.family_contacts"
                        class="text-error text-caption"
                    >
                        {{ form.errors.family_contacts }}
                    </div>
                </v-card-text>
            </v-card>

            <v-card class="mb-4">
                <v-card-title class="d-flex align-center justify-space-between">
                    <span>Documentos (opcional)</span>
                    <v-btn size="small" variant="tonal" prepend-icon="mdi-plus" @click="addDocument">
                        Agregar
                    </v-btn>
                </v-card-title>
                <v-card-text>
                    <div
                        v-if="form.documents.length === 0"
                        class="text-medium-emphasis text-body-2"
                    >
                        Sin documentos adicionales.
                    </div>
                    <div
                        v-for="(document, index) in form.documents"
                        :key="index"
                        class="mb-6 pa-4 rounded-lg"
                        style="background: #f8fafc"
                    >
                        <div class="d-flex justify-space-between align-center mb-3">
                            <div class="text-subtitle-2">Documento {{ index + 1 }}</div>
                            <v-btn
                                icon="mdi-delete-outline"
                                size="small"
                                variant="text"
                                color="error"
                                @click="removeDocument(index)"
                            />
                        </div>
                        <v-row>
                            <v-col cols="12" md="4">
                                <v-text-field
                                    v-model="document.document_type"
                                    label="Tipo"
                                    :error-messages="form.errors[`documents.${index}.document_type`]"
                                />
                            </v-col>
                            <v-col cols="12" md="4">
                                <v-text-field
                                    v-model="document.document_number"
                                    label="Número"
                                    :error-messages="form.errors[`documents.${index}.document_number`]"
                                />
                            </v-col>
                            <v-col cols="12" md="4">
                                <v-text-field
                                    v-model="document.issuing_entity"
                                    label="Entidad emisora"
                                    :error-messages="form.errors[`documents.${index}.issuing_entity`]"
                                />
                            </v-col>
                            <v-col cols="12" md="6">
                                <v-text-field
                                    v-model="document.issue_date"
                                    label="Fecha de emisión"
                                    type="date"
                                />
                            </v-col>
                            <v-col cols="12" md="6">
                                <v-text-field
                                    v-model="document.expiry_date"
                                    label="Fecha de vencimiento"
                                    type="date"
                                />
                            </v-col>
                            <v-col cols="12">
                                <v-textarea
                                    v-model="document.observation"
                                    label="Observación"
                                    rows="2"
                                />
                            </v-col>
                        </v-row>
                    </div>
                </v-card-text>
            </v-card>

            <div class="d-flex justify-end ga-3">
                <Link :href="route('students.index')" class="text-decoration-none">
                    <v-btn variant="text">Cancelar</v-btn>
                </Link>
                <v-btn
                    type="submit"
                    color="primary"
                    :loading="form.processing"
                    prepend-icon="mdi-content-save"
                >
                    Guardar
                </v-btn>
            </div>
        </v-form>
    </AppLayout>
</template>
