<script setup lang="ts">
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { EvaluationCategory, Paginated, ParishSummary } from '@/types';

const props = defineProps<{
    categories: Paginated<EvaluationCategory>;
    weightSum: number;
    filters: {
        search?: string | null;
        parish_id?: number | string | null;
        active_only?: boolean;
    };
    parishes: ParishSummary[];
}>();

const weightOk = computed(() => Math.abs(Number(props.weightSum) - 100) < 0.01);

const applyFilters = (overrides: Record<string, unknown> = {}): void => {
    router.get(
        '/evaluation-categories',
        {
            search: props.filters.search || undefined,
            parish_id: props.filters.parish_id || undefined,
            active_only: props.filters.active_only ?? true,
            ...overrides,
        },
        { preserveState: true, replace: true },
    );
};

const deactivate = (category: EvaluationCategory): void => {
    if (!confirm(`¿Desactivar la categoría "${category.name}"?`)) {
        return;
    }

    router.delete(`/evaluation-categories/${category.id}`);
};
</script>

<template>
    <AppLayout title="Categorías de evaluación">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Categorías</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Pesos parametrizables por parroquia o plantillas globales.
                </p>
            </div>
            <v-btn color="primary" prepend-icon="mdi-plus" :href="'/evaluation-categories/create'" tag="a">
                Nueva categoría
            </v-btn>
        </div>

        <v-alert
            :type="weightOk ? 'success' : 'warning'"
            variant="tonal"
            class="mb-4"
            :title="weightOk ? 'Pesos válidos' : 'Los pesos no suman 100'"
        >
            Suma actual de categorías activas en el alcance: <strong>{{ Number(weightSum).toFixed(2) }}</strong>.
            Al guardar una evaluación, las categorías usadas deben sumar exactamente 100.
        </v-alert>

        <v-card class="mb-4">
            <v-card-text class="d-flex flex-wrap ga-3">
                <v-text-field
                    :model-value="filters.search ?? ''"
                    label="Buscar"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 260px"
                    @update:model-value="(v) => applyFilters({ search: v || undefined })"
                />
                <v-select
                    v-if="parishes.length"
                    :model-value="filters.parish_id ?? null"
                    :items="parishes"
                    item-title="name"
                    item-value="id"
                    label="Parroquia"
                    density="compact"
                    hide-details
                    clearable
                    style="max-width: 240px"
                    @update:model-value="(v) => applyFilters({ parish_id: v || undefined })"
                />
            </v-card-text>
        </v-card>

        <v-card>
            <v-data-table
                :headers="[
                    { title: 'Nombre', key: 'name' },
                    { title: 'Peso', key: 'weight' },
                    { title: 'Alcance', key: 'parish' },
                    { title: 'Estado', key: 'is_active' },
                    { title: 'Acciones', key: 'actions', sortable: false },
                ]"
                :items="categories.data"
                :items-per-page="-1"
                hide-default-footer
            >
                <template #item.weight="{ item }">
                    {{ Number(item.weight).toFixed(2) }}%
                </template>
                <template #item.parish="{ item }">
                    <v-chip size="small" variant="tonal" :color="item.parish_id ? 'primary' : 'secondary'">
                        {{ item.parish?.name ?? 'Global' }}
                    </v-chip>
                </template>
                <template #item.is_active="{ item }">
                    <v-chip size="small" :color="item.is_active ? 'success' : 'default'" variant="tonal">
                        {{ item.is_active ? 'Activa' : 'Inactiva' }}
                    </v-chip>
                </template>
                <template #item.actions="{ item }">
                    <div class="d-flex ga-1">
                        <v-btn
                            icon="mdi-pencil"
                            size="small"
                            variant="text"
                            color="primary"
                            :href="`/evaluation-categories/${item.id}/edit`"
                        />
                        <v-btn
                            v-if="item.is_active"
                            icon="mdi-cancel"
                            size="small"
                            variant="text"
                            color="error"
                            @click="deactivate(item)"
                        />
                    </div>
                </template>
            </v-data-table>
        </v-card>

        <div v-if="categories.last_page > 1" class="d-flex justify-center mt-4">
            <v-pagination
                :model-value="categories.current_page"
                :length="categories.last_page"
                @update:model-value="(page) => applyFilters({ page })"
            />
        </div>
    </AppLayout>
</template>
