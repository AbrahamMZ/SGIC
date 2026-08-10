<script setup lang="ts">
import { computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { FamilyContact, ParishSummary, Student } from '@/types';

const props = defineProps<{
    student: Student;
    parishes: ParishSummary[];
}>();

const toDateInput = (value?: string | null): string => {
    if (!value) {
        return '';
    }

    return value.slice(0, 10);
};

const mapContact = (contact: FamilyContact): FamilyContact => ({
    id: contact.id,
    relationship_type: contact.relationship_type,
    first_name: contact.first_name,
    last_name: contact.last_name,
    phone: contact.phone,
    email: contact.email ?? '',
    address: contact.address ?? '',
    occupation: contact.occupation ?? '',
    is_emergency_contact: Boolean(contact.is_emergency_contact),
    is_primary_contact: Boolean(contact.is_primary_contact),
    is_active: contact.is_active !== false,
});

const form = useForm({
    parish_id: props.student.parish_id,
    first_name: props.student.first_name,
    last_name: props.student.last_name,
    second_last_name: props.student.second_last_name ?? '',
    date_of_birth: toDateInput(props.student.date_of_birth),
    gender: props.student.gender as 'M' | 'F',
    address: props.student.address ?? '',
    phone: props.student.phone ?? '',
    email: props.student.email ?? '',
    baptism_certificate_number: props.student.baptism_certificate_number ?? '',
    baptism_date: toDateInput(props.student.baptism_date),
    baptism_parish: props.student.baptism_parish ?? '',
    first_communion_date: toDateInput(props.student.first_communion_date),
    confirmation_date: toDateInput(props.student.confirmation_date),
    is_baptized: Boolean(props.student.is_baptized),
    is_active: Boolean(props.student.is_active),
    family_contacts: (props.student.family_contacts ?? []).map(mapContact),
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
        relationship_type: 'padre',
        first_name: '',
        last_name: '',
        phone: '',
        email: '',
        address: '',
        occupation: '',
        is_emergency_contact: false,
        is_primary_contact: false,
        is_active: true,
    });
};

const removeContact = (index: number): void => {
    if (form.family_contacts.length <= 1) {
        return;
    }
    form.family_contacts.splice(index, 1);
};

const submit = (): void => {
    form.put(route('students.update', props.student.id));
};
</script>

<template>
    <AppLayout title="Editar estudiante">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Editar estudiante</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Actualiza datos personales y contactos
                </p>
            </div>
            <Link :href="route('students.show', student.id)" class="text-decoration-none">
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
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model="form.last_name"
                                label="Apellido paterno"
                                :error-messages="form.errors.last_name"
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
                            <v-switch v-model="form.is_baptized" label="Bautizado" color="primary" />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-switch v-model="form.is_active" label="Estudiante activo" color="primary" />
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
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field v-model="form.baptism_date" label="Fecha de bautismo" type="date" />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field v-model="form.baptism_parish" label="Parroquia de bautismo" />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.first_communion_date"
                                label="Fecha primera comunión"
                                type="date"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.confirmation_date"
                                label="Fecha confirmación"
                                type="date"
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
                        :key="contact.id ?? `new-${index}`"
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
                                />
                            </v-col>
                            <v-col cols="12" md="4">
                                <v-text-field v-model="contact.first_name" label="Nombre" />
                            </v-col>
                            <v-col cols="12" md="4">
                                <v-text-field v-model="contact.last_name" label="Apellido" />
                            </v-col>
                            <v-col cols="12" md="4">
                                <v-text-field v-model="contact.phone" label="Teléfono" />
                            </v-col>
                            <v-col cols="12" md="4">
                                <v-text-field v-model="contact.email" label="Correo" type="email" />
                            </v-col>
                            <v-col cols="12" md="4">
                                <v-text-field v-model="contact.occupation" label="Ocupación" />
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
                </v-card-text>
            </v-card>

            <div class="d-flex justify-end ga-3">
                <Link :href="route('students.show', student.id)" class="text-decoration-none">
                    <v-btn variant="text">Cancelar</v-btn>
                </Link>
                <v-btn
                    type="submit"
                    color="primary"
                    :loading="form.processing"
                    prepend-icon="mdi-content-save"
                >
                    Guardar cambios
                </v-btn>
            </div>
        </v-form>
    </AppLayout>
</template>
