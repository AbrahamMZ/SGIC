<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Parish } from '@/types';

const props = defineProps<{
    parish: Parish;
}>();

const deactivate = (): void => {
    if (!confirm(`¿Desactivar la parroquia ${props.parish.name}?`)) {
        return;
    }

    router.delete(route('parishes.destroy', props.parish.id));
};
</script>

<template>
    <AppLayout title="Detalle de parroquia">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">{{ parish.name }}</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Código {{ parish.code }}
                </p>
            </div>
            <div class="d-flex flex-wrap ga-2">
                <Link :href="route('parishes.index')" class="text-decoration-none">
                    <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
                </Link>
                <Link :href="route('parishes.edit', parish.id)" class="text-decoration-none">
                    <v-btn color="primary" prepend-icon="mdi-pencil">Editar</v-btn>
                </Link>
                <v-btn
                    v-if="parish.is_active"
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
                            :color="parish.is_active ? 'success' : 'secondary'"
                            variant="tonal"
                        >
                            {{ parish.is_active ? 'Activa' : 'Inactiva' }}
                        </v-chip>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="4">
                <v-card class="mb-4">
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis text-uppercase mb-2">
                            Usuarios
                        </div>
                        <div class="text-h4 font-weight-bold text-primary">
                            {{ parish.users_count ?? 0 }}
                        </div>
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="4">
                <v-card class="mb-4">
                    <v-card-text>
                        <div class="text-caption text-medium-emphasis text-uppercase mb-2">
                            Estudiantes
                        </div>
                        <div class="text-h4 font-weight-bold text-primary">
                            {{ parish.students_count ?? 0 }}
                        </div>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>

        <v-card>
            <v-card-title>Información de contacto</v-card-title>
            <v-card-text>
                <v-list lines="two">
                    <v-list-item
                        title="Dirección"
                        :subtitle="parish.address || 'Sin dirección'"
                        prepend-icon="mdi-map-marker-outline"
                    />
                    <v-list-item
                        title="Teléfono"
                        :subtitle="parish.phone || 'Sin teléfono'"
                        prepend-icon="mdi-phone-outline"
                    />
                    <v-list-item
                        title="Correo"
                        :subtitle="parish.email || 'Sin correo'"
                        prepend-icon="mdi-email-outline"
                    />
                </v-list>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
