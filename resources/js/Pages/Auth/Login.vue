<script setup lang="ts">
import { useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import type { AppPageProps } from '@/types';

const page = usePage<AppPageProps>();
const flashSuccess = computed(() => page.props.flash.success ?? null);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = (): void => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout title="Iniciar sesión">
        <v-card width="100%" max-width="420" class="pa-2">
            <v-card-text>
                <div class="text-center mb-6">
                    <v-avatar color="primary" size="56" rounded="lg" class="mb-3">
                        <v-icon icon="mdi-church" color="white" size="32" />
                    </v-avatar>
                    <h1 class="text-h4 font-weight-bold text-primary mb-1">SIGC</h1>
                    <p class="text-body-2 text-medium-emphasis mb-0">
                        Sistema de Gestión Parroquial
                    </p>
                </div>

                <v-alert
                    v-if="flashSuccess"
                    type="success"
                    variant="tonal"
                    class="mb-4"
                    density="comfortable"
                >
                    {{ flashSuccess }}
                </v-alert>

                <v-form @submit.prevent="submit">
                    <v-text-field
                        v-model="form.email"
                        label="Correo electrónico"
                        type="email"
                        autocomplete="username"
                        prepend-inner-icon="mdi-email-outline"
                        :error-messages="form.errors.email"
                        class="mb-2"
                        autofocus
                    />

                    <v-text-field
                        v-model="form.password"
                        label="Contraseña"
                        type="password"
                        autocomplete="current-password"
                        prepend-inner-icon="mdi-lock-outline"
                        :error-messages="form.errors.password"
                        class="mb-2"
                    />

                    <v-checkbox
                        v-model="form.remember"
                        label="Recordarme"
                        color="primary"
                        hide-details
                        class="mb-4"
                    />

                    <v-btn
                        type="submit"
                        color="primary"
                        block
                        size="large"
                        :loading="form.processing"
                    >
                        Iniciar sesión
                    </v-btn>
                </v-form>

                <p class="text-caption text-medium-emphasis text-center mt-6 mb-0">
                    ¿Problemas para ingresar? Contacta al administrador.
                </p>
            </v-card-text>
        </v-card>
    </GuestLayout>
</template>
