<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { AppPageProps, Paginated, ParishSummary, User, UserRole } from '@/types';

const props = defineProps<{
    users: Paginated<User>;
    filters: {
        search: string;
        role: string;
        parish_id: string | number | '';
        is_active: string | boolean | '';
    };
    parishes: ParishSummary[];
    roles: UserRole[];
}>();

const page = usePage<AppPageProps>();
const authUserId = computed(() => page.props.auth.user?.id);

const search = ref(props.filters.search ?? '');
const role = ref(props.filters.role ?? '');
const parishId = ref(
    props.filters.parish_id === '' || props.filters.parish_id === null
        ? ''
        : String(props.filters.parish_id),
);
const isActive = ref(
    props.filters.is_active === true || props.filters.is_active === '1'
        ? '1'
        : props.filters.is_active === false || props.filters.is_active === '0'
          ? '0'
          : '',
);

let searchTimer: ReturnType<typeof setTimeout> | null = null;

const roleLabels: Record<UserRole, string> = {
    admin: 'Administrador',
    secretario: 'Secretario',
    catequista: 'Catequista',
    tesorera: 'Tesorera',
    padre: 'Padre',
};

const headers = [
    { title: 'Nombre', key: 'full_name' },
    { title: 'Correo', key: 'email' },
    { title: 'Rol', key: 'role', sortable: false },
    { title: 'Parroquia', key: 'parish', sortable: false },
    { title: 'Estado', key: 'is_active', sortable: false },
    { title: 'Acciones', key: 'actions', sortable: false },
];

const statusOptions = [
    { title: 'Todos', value: '' },
    { title: 'Activos', value: '1' },
    { title: 'Inactivos', value: '0' },
];

const roleOptions = computed(() => [
    { title: 'Todos', value: '' },
    ...props.roles.map((value) => ({ title: roleLabels[value], value })),
]);

const parishOptions = computed(() => [
    { title: 'Todas', value: '' },
    ...props.parishes.map((parish) => ({
        title: parish.name,
        value: String(parish.id),
    })),
]);

const itemsLength = computed(() => props.users.total);

const applyFilters = (pageNumber = 1): void => {
    router.get(
        route('users.index'),
        {
            search: search.value || undefined,
            role: role.value || undefined,
            parish_id: parishId.value || undefined,
            is_active: isActive.value === '' ? undefined : isActive.value,
            page: pageNumber > 1 ? pageNumber : undefined,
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

watch([role, parishId, isActive], () => applyFilters());

const onOptionsUpdate = (options: { page: number }): void => {
    if (options.page !== props.users.current_page) {
        applyFilters(options.page);
    }
};

const deactivate = (user: User): void => {
    if (user.id === authUserId.value) {
        alert('No puedes desactivar tu propio usuario.');
        return;
    }

    if (!confirm(`¿Desactivar al usuario ${user.full_name ?? user.email}?`)) {
        return;
    }

    router.delete(route('users.destroy', user.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AppLayout title="Usuarios">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Usuarios</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Gestión de cuentas y roles del sistema
                </p>
            </div>
            <Link :href="route('users.create')" class="text-decoration-none">
                <v-btn color="primary" prepend-icon="mdi-plus">
                    Nuevo usuario
                </v-btn>
            </Link>
        </div>

        <v-card>
            <v-card-text class="d-flex flex-wrap ga-3">
                <v-text-field
                    v-model="search"
                    label="Buscar"
                    placeholder="Nombre o correo"
                    prepend-inner-icon="mdi-magnify"
                    density="comfortable"
                    hide-details
                    clearable
                    class="flex-grow-1"
                    style="min-width: 220px"
                />
                <v-select
                    v-model="role"
                    :items="roleOptions"
                    item-title="title"
                    item-value="value"
                    label="Rol"
                    density="comfortable"
                    hide-details
                    style="min-width: 160px"
                />
                <v-select
                    v-model="parishId"
                    :items="parishOptions"
                    item-title="title"
                    item-value="value"
                    label="Parroquia"
                    density="comfortable"
                    hide-details
                    style="min-width: 200px"
                />
                <v-select
                    v-model="isActive"
                    :items="statusOptions"
                    item-title="title"
                    item-value="value"
                    label="Estado"
                    density="comfortable"
                    hide-details
                    style="min-width: 150px"
                />
            </v-card-text>

            <v-data-table-server
                :headers="headers"
                :items="users.data"
                :items-length="itemsLength"
                :items-per-page="users.per_page"
                :page="users.current_page"
                item-value="id"
                class="elevation-0"
                @update:options="onOptionsUpdate"
            >
                <template #item.full_name="{ item }">
                    {{ item.full_name || `${item.name} ${item.last_name}` }}
                </template>

                <template #item.role="{ item }">
                    <v-chip size="small" color="primary" variant="tonal">
                        {{ roleLabels[item.role] }}
                    </v-chip>
                </template>

                <template #item.parish="{ item }">
                    {{ item.parish?.name || '—' }}
                </template>

                <template #item.is_active="{ item }">
                    <v-chip
                        size="small"
                        :color="item.is_active ? 'success' : 'secondary'"
                        variant="tonal"
                    >
                        {{ item.is_active ? 'Activo' : 'Inactivo' }}
                    </v-chip>
                </template>

                <template #item.actions="{ item }">
                    <div class="d-flex ga-1">
                        <v-btn
                            icon="mdi-eye-outline"
                            size="small"
                            variant="text"
                            color="primary"
                            @click="router.visit(route('users.show', item.id))"
                        />
                        <v-btn
                            icon="mdi-pencil-outline"
                            size="small"
                            variant="text"
                            color="primary"
                            @click="router.visit(route('users.edit', item.id))"
                        />
                        <v-btn
                            v-if="item.is_active && item.id !== authUserId"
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
                        No se encontraron usuarios con los filtros actuales.
                    </div>
                </template>
            </v-data-table-server>
        </v-card>
    </AppLayout>
</template>
