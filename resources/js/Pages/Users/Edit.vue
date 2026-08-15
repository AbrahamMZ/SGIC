<script setup lang="ts">
import { computed } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { AppPageProps, ParishSummary, PermissionOption, User, UserRole } from '@/types';

const props = defineProps<{
    user: User;
    parishes: ParishSummary[];
    roles: UserRole[];
    permissions?: PermissionOption[];
    userPermissionIds?: number[];
}>();

const page = usePage<AppPageProps>();
const isSelf = computed(() => page.props.auth.user?.id === props.user.id);

const form = useForm({
    name: props.user.name,
    last_name: props.user.last_name,
    email: props.user.email,
    password: '',
    password_confirmation: '',
    role: props.user.role,
    parish_id: props.user.parish_id,
    is_active: props.user.is_active,
    permission_ids: [...(props.userPermissionIds ?? [])],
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

    form.put(route('users.update', props.user.id));
};
</script>

<template>
    <AppLayout title="Editar usuario">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Editar usuario</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    {{ user.full_name || `${user.name} ${user.last_name}` }}
                </p>
            </div>
            <Link :href="route('users.show', user.id)" class="text-decoration-none">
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
                                label="Nueva contraseña"
                                type="password"
                                hint="Déjalo vacío para mantener la actual"
                                persistent-hint
                                :error-messages="form.errors.password"
                            />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field
                                v-model="form.password_confirmation"
                                label="Confirmar contraseña"
                                type="password"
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
                                :disabled="isSelf"
                                :error-messages="form.errors.is_active"
                            />
                            <div v-if="isSelf" class="text-caption text-medium-emphasis">
                                No puedes desactivar tu propio usuario.
                            </div>
                        </v-col>
                        <v-col v-if="permissions?.length" cols="12">
                            <div class="text-subtitle-2 mb-2">Permisos adicionales</div>
                            <p class="text-caption text-medium-emphasis mb-3">
                                Otorga permisos extra además de los del rol (por ejemplo, autorizar inscripción extemporánea).
                            </p>
                            <v-checkbox
                                v-for="permission in permissions"
                                :key="permission.id"
                                v-model="form.permission_ids"
                                :label="permission.label"
                                :value="permission.id"
                                color="primary"
                                hide-details
                                density="compact"
                            />
                        </v-col>
                    </v-row>

                    <div class="d-flex justify-end ga-3 mt-2">
                        <Link :href="route('users.show', user.id)" class="text-decoration-none">
                            <v-btn variant="text">Cancelar</v-btn>
                        </Link>
                        <v-btn
                            type="submit"
                            color="primary"
                            :loading="form.processing"
                            prepend-icon="mdi-content-save"
                        >
                            Actualizar
                        </v-btn>
                    </div>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
