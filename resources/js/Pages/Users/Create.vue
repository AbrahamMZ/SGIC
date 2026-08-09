<script setup lang="ts">
import { computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { ParishSummary, UserRole } from '@/types';

const props = defineProps<{
    parishes: ParishSummary[];
    roles: UserRole[];
}>();

const form = useForm({
    name: '',
    last_name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'catequista' as UserRole,
    parish_id: null as number | null,
    is_active: true,
});

const roleLabels: Record<UserRole, string> = {
    admin: 'Administrador',
    secretario: 'Secretario',
    catequista: 'Catequista',
    tesorera: 'Tesorera',
    padre: 'Padre',
};

const roleOptions = computed(() =>
    props.roles.map((value) => ({ title: roleLabels[value], value })),
);

const parishOptions = computed(() =>
    props.parishes.map((parish) => ({ title: parish.name, value: parish.id })),
);

const parishRequired = computed(() => form.role !== 'admin');

const submit = (): void => {
    if (form.role === 'admin') {
        form.parish_id = null;
    }

    form.post(route('users.store'));
};
</script>

<template>
    <AppLayout title="Nuevo usuario">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Nuevo usuario</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Crea una cuenta con rol y parroquia
                </p>
            </div>
            <Link :href="route('users.index')" class="text-decoration-none">
                <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
            </Link>
        </div>

        <v-card max-width="800">
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-row>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.name"
                                label="Nombre"
                                :error-messages="form.errors.name"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.last_name"
                                label="Apellido"
                                :error-messages="form.errors.last_name"
                                required
                            />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field
                                v-model="form.email"
                                label="Correo electrónico"
                                type="email"
                                :error-messages="form.errors.email"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.password"
                                label="Contraseña"
                                type="password"
                                :error-messages="form.errors.password"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.password_confirmation"
                                label="Confirmar contraseña"
                                type="password"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.role"
                                :items="roleOptions"
                                item-title="title"
                                item-value="value"
                                label="Rol"
                                :error-messages="form.errors.role"
                                required
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select
                                v-model="form.parish_id"
                                :items="parishOptions"
                                item-title="title"
                                item-value="value"
                                label="Parroquia"
                                :disabled="!parishRequired"
                                :error-messages="form.errors.parish_id"
                                clearable
                                :required="parishRequired"
                            />
                        </v-col>
                        <v-col cols="12">
                            <v-switch
                                v-model="form.is_active"
                                label="Usuario activo"
                                color="primary"
                                :error-messages="form.errors.is_active"
                            />
                        </v-col>
                    </v-row>

                    <div class="d-flex justify-end ga-3 mt-2">
                        <Link :href="route('users.index')" class="text-decoration-none">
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
