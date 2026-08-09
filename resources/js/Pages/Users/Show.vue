<script setup lang="ts">
import { computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { AppPageProps, User, UserRole } from '@/types';

const props = defineProps<{
    user: User;
}>();

const page = usePage<AppPageProps>();
const isSelf = computed(() => page.props.auth.user?.id === props.user.id);

const roleLabels: Record<UserRole, string> = {
    admin: 'Administrador',
    secretario: 'Secretario',
    catequista: 'Catequista',
    tesorera: 'Tesorera',
    padre: 'Padre',
};

const deactivate = (): void => {
    if (isSelf.value) {
        alert('No puedes desactivar tu propio usuario.');
        return;
    }

    if (!confirm(`¿Desactivar al usuario ${props.user.full_name ?? props.user.email}?`)) {
        return;
    }

    router.delete(route('users.destroy', props.user.id));
};
</script>

<template>
    <AppLayout title="Detalle de usuario">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">
                    {{ user.full_name || `${user.name} ${user.last_name}` }}
                </h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    {{ user.email }}
                </p>
            </div>
            <div class="d-flex flex-wrap ga-2">
                <Link :href="route('users.index')" class="text-decoration-none">
                    <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
                </Link>
                <Link :href="route('users.edit', user.id)" class="text-decoration-none">
                    <v-btn color="primary" prepend-icon="mdi-pencil">Editar</v-btn>
                </Link>
                <v-btn
                    v-if="user.is_active && !isSelf"
                    color="warning"
                    variant="tonal"
                    prepend-icon="mdi-account-off-outline"
                    @click="deactivate"
                >
                    Desactivar
                </v-btn>
            </div>
        </div>

        <v-row>
            <v-col cols="12" md="4">
                <v-card class="mb-4">
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis text-uppercase mb-2">
                            Estado
                        </div>
                        <v-chip
                            :color="user.is_active ? 'success' : 'secondary'"
                            variant="tonal"
                        >
                            {{ user.is_active ? 'Activo' : 'Inactivo' }}
                        </v-chip>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="4">
                <v-card class="mb-4">
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis text-uppercase mb-2">
                            Rol
                        </div>
                        <v-chip color="primary" variant="tonal">
                            {{ roleLabels[user.role] }}
                        </v-chip>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="4">
                <v-card class="mb-4">
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis text-uppercase mb-2">
                            Parroquia
                        </div>
                        <div class="text-subtitle-1 font-weight-medium">
                            {{ user.parish?.name || 'Sin parroquia' }}
                        </div>
                        <div v-if="user.parish?.code" class="text-caption text-medium-emphasis">
                            {{ user.parish.code }}
                        </div>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>

        <v-card>
            <v-card-title>Datos de la cuenta</v-card-title>
            <v-card-text>
                <v-list lines="two">
                    <v-list-item
                        title="Nombre"
                        :subtitle="user.name"
                        prepend-icon="mdi-account-outline"
                    />
                    <v-list-item
                        title="Apellido"
                        :subtitle="user.last_name"
                        prepend-icon="mdi-account-outline"
                    />
                    <v-list-item
                        title="Correo"
                        :subtitle="user.email"
                        prepend-icon="mdi-email-outline"
                    />
                </v-list>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
