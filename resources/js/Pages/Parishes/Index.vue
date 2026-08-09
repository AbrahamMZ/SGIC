<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Paginated, Parish } from '@/types';

const props = defineProps<{
    parishes: Paginated<Parish>;
    filters: {
        search: string;
        is_active: string | boolean | '';
    };
}>();

const search = ref(props.filters.search ?? '');
const isActive = ref(
    props.filters.is_active === true || props.filters.is_active === '1'
        ? '1'
        : props.filters.is_active === false || props.filters.is_active === '0'
          ? '0'
          : '',
);

let searchTimer: ReturnType<typeof setTimeout> | null = null;

const headers = [
    { title: 'Nombre', key: 'name' },
    { title: 'Código', key: 'code' },
    { title: 'Correo', key: 'email' },
    { title: 'Usuarios', key: 'users_count', sortable: false },
    { title: 'Estudiantes', key: 'students_count', sortable: false },
    { title: 'Estado', key: 'is_active', sortable: false },
    { title: 'Acciones', key: 'actions', sortable: false },
];

const statusOptions = [
    { title: 'Todos', value: '' },
    { title: 'Activas', value: '1' },
    { title: 'Inactivas', value: '0' },
];

const itemsLength = computed(() => props.parishes.total);

const applyFilters = (page = 1): void => {
    router.get(
        route('parishes.index'),
        {
            search: search.value || undefined,
            is_active: isActive.value === '' ? undefined : isActive.value,
            page: page > 1 ? page : undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },
    );
};

watch(search, () => {
    if (searchTimer) {
        clearTimeout(searchTimer);
    }

    searchTimer = setTimeout(() => applyFilters(), 350);
});

watch(isActive, () => applyFilters());

const onOptionsUpdate = (options: { page: number }): void => {
    if (options.page !== props.parishes.current_page) {
        applyFilters(options.page);
    }
};

const deactivate = (parish: Parish): void => {
    if (!confirm(`¿Desactivar la parroquia ${parish.name}?`)) {
        return;
    }

    router.delete(route('parishes.destroy', parish.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AppLayout title="Parroquias">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Parroquias</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Administración de parroquias del sistema
                </p>
            </div>
            <Link :href="route('parishes.create')" class="text-decoration-none">
                <v-btn color="primary" prepend-icon="mdi-plus">
                    Nueva parroquia
                </v-btn>
            </Link>
        </div>

        <v-card>
            <v-card-text class="d-flex flex-wrap ga-3">
                <v-text-field
                    v-model="search"
                    label="Buscar"
                    placeholder="Nombre, código o correo"
                    prepend-inner-icon="mdi-magnify"
                    density="comfortable"
                    hide-details
                    clearable
                    class="flex-grow-1"
                    style="min-width: 220px"
                />
                <v-select
                    v-model="isActive"
                    :items="statusOptions"
                    item-title="title"
                    item-value="value"
                    label="Estado"
                    density="comfortable"
                    hide-details
                    style="min-width: 160px"
                />
            </v-card-text>

            <v-data-table-server
                :headers="headers"
                :items="parishes.data"
                :items-length="itemsLength"
                :items-per-page="parishes.per_page"
                :page="parishes.current_page"
                item-value="id"
                class="elevation-0"
                @update:options="onOptionsUpdate"
            >
                <template #item.email="{ item }">
                    {{ item.email || '—' }}
                </template>

                <template #item.is_active="{ item }">
                    <v-chip
                        size="small"
                        :color="item.is_active ? 'success' : 'secondary'"
                        variant="tonal"
                    >
                        {{ item.is_active ? 'Activa' : 'Inactiva' }}
                    </v-chip>
                </template>

                <template #item.actions="{ item }">
                    <div class="d-flex ga-1">
                        <v-btn
                            icon="mdi-eye-outline"
                            size="small"
                            variant="text"
                            color="primary"
                            @click="router.visit(route('parishes.show', item.id))"
                        />
                        <v-btn
                            icon="mdi-pencil-outline"
                            size="small"
                            variant="text"
                            color="primary"
                            @click="router.visit(route('parishes.edit', item.id))"
                        />
                        <v-btn
                            v-if="item.is_active"
                            icon="mdi-account-off-outline"
                            size="small"
                            variant="text"
                            color="warning"
                            @click="deactivate(item)"
                        />
                    </div>
                </template>

                <template #no-data>
                    <div class="text-center py-10 text-medium-emphasis">
                        No se encontraron parroquias con los filtros actuales.
                    </div>
                </template>
            </v-data-table-server>
        </v-card>
    </AppLayout>
</template>
