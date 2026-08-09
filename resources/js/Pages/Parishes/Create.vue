<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const form = useForm({
    name: '',
    code: '',
    address: '',
    phone: '',
    email: '',
    is_active: true,
});

const submit = (): void => {
    form.post(route('parishes.store'));
};
</script>

<template>
    <AppLayout title="Nueva parroquia">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Nueva parroquia</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Registra una parroquia en el sistema
                </p>
            </div>
            <Link :href="route('parishes.index')" class="text-decoration-none">
                <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
            </Link>
        </div>

        <v-card max-width="800">
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-row>
                        <v-col cols="12" md="8">
                            <v-text-field
                                v-model="form.name"
                                label="Nombre"
                                :error-messages="form.errors.name"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-text-field
                                v-model="form.code"
                                label="Código"
                                :error-messages="form.errors.code"
                                required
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
                            <v-text-field
                                v-model="form.phone"
                                label="Teléfono"
                                :error-messages="form.errors.phone"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.email"
                                label="Correo electrónico"
                                type="email"
                                :error-messages="form.errors.email"
                            />
                        </v-col>
                        <v-col cols="12">
                            <v-switch
                                v-model="form.is_active"
                                label="Parroquia activa"
                                color="primary"
                                :error-messages="form.errors.is_active"
                            />
                        </v-col>
                    </v-row>

                    <div class="d-flex justify-end ga-3 mt-2">
                        <Link :href="route('parishes.index')" class="text-decoration-none">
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
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
