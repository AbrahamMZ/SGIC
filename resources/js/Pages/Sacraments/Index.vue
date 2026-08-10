<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Paginated } from '@/types';

interface SacramentRow {
    id: number;
    sacrament_type: string;
    sacrament_type_label?: string;
    sacrament_date: string;
    is_verified: boolean;
    student?: { first_name: string; last_name: string; second_last_name?: string | null } | null;
    parish?: { name: string } | null;
    active_certificate?: { certificate_folio: string } | null;
}

const props = defineProps<{
    sacraments: Paginated<SacramentRow>;
    filters: { search?: string | null; sacrament_type?: string | null };
    sacramentTypes: string[];
}>();

const typeLabels: Record<string, string> = {
    bautismo: 'Bautismo',
    primera_comunion: 'Primera Comunión',
    confirmacion: 'Confirmación',
};

const applyFilters = (overrides: Record<string, unknown> = {}): void => {
    router.get(
        '/sacraments',
        {
            search: props.filters.search || undefined,
            sacrament_type: props.filters.sacrament_type || undefined,
            ...overrides,
        },
        { preserveState: true, replace: true },
    );
};

const studentName = (row: SacramentRow): string => {
    const s = row.student;
    if (!s) {
        return '—';
    }

    return [s.first_name, s.last_name, s.second_last_name].filter(Boolean).join(' ');
};
</script>

<template>
    <AppLayout title="Sacramentos">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Sacramentos</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Registro canónico y certificados PDF
                </p>
            </div>
            <Link :href="route('sacraments.create')" class="text-decoration-none">
                <v-btn color="primary" prepend-icon="mdi-plus">Registrar</v-btn>
            </Link>
        </div>

        <v-card class="mb-4">
            <v-card-text class="d-flex flex-wrap ga-3">
                <v-text-field
                    :model-value="filters.search ?? ''"
                    label="Buscar"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 220px"
                    @update:model-value="(v) => applyFilters({ search: v || undefined })"
                />
                <v-select
                    :model-value="filters.sacrament_type ?? null"
                    :items="sacramentTypes.map((t) => ({ title: typeLabels[t] ?? t, value: t }))"
                    label="Tipo"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 220px"
                    @update:model-value="(v) => applyFilters({ sacrament_type: v || undefined })"
                />
            </v-card-text>
        </v-card>

        <v-card>
            <v-data-table
                :headers="[
                    { title: 'Estudiante', key: 'student' },
                    { title: 'Sacramento', key: 'sacrament_type' },
                    { title: 'Fecha', key: 'sacrament_date' },
                    { title: 'Folio', key: 'folio' },
                    { title: 'Verificado', key: 'is_verified' },
                    { title: 'Acciones', key: 'actions', sortable: false },
                ]"
                :items="sacraments.data"
                :items-per-page="-1"
                hide-default-footer
            >
                <template #item.student="{ item }">
                    {{ studentName(item) }}
                </template>
                <template #item.sacrament_type="{ item }">
                    {{ item.sacrament_type_label ?? typeLabels[item.sacrament_type] ?? item.sacrament_type }}
                </template>
                <template #item.folio="{ item }">
                    {{ item.active_certificate?.certificate_folio ?? '—' }}
                </template>
                <template #item.is_verified="{ item }">
                    <v-chip size="small" :color="item.is_verified ? 'success' : 'warning'" variant="tonal">
                        {{ item.is_verified ? 'Sí' : 'Pendiente' }}
                    </v-chip>
                </template>
                <template #item.actions="{ item }">
                    <Link :href="route('sacraments.show', item.id)" class="text-decoration-none">
                        <v-btn icon="mdi-eye" size="small" variant="text" color="primary" />
                    </Link>
                </template>
            </v-data-table>
        </v-card>
    </AppLayout>
</template>
