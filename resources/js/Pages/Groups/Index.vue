<script setup lang="ts">
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Paginated } from '@/types';

interface GroupRow {
    id: number;
    name: string;
    max_capacity: number;
    is_active: boolean;
    enrollments_count?: number;
    parish?: { name: string } | null;
    school_year?: { name: string } | null;
    academic_level?: { level_name: string; level_code: string } | null;
}

const props = defineProps<{
    groups: Paginated<GroupRow>;
    canManage: boolean;
}>();

const headers = [
    { title: 'Nombre', key: 'name' },
    { title: 'Nivel', key: 'academic_level' },
    { title: 'Año', key: 'school_year' },
    { title: 'Cupo', key: 'capacity', sortable: false },
    { title: 'Estado', key: 'is_active', sortable: false },
    { title: 'Acciones', key: 'actions', sortable: false },
];

const itemsLength = computed(() => props.groups.total);
</script>

<template>
    <AppLayout title="Grupos">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Grupos</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Cupo, catequistas y listas de estudiantes
                </p>
            </div>
            <Link v-if="canManage" :href="route('groups.create')" class="text-decoration-none">
                <v-btn color="primary" prepend-icon="mdi-plus">Nuevo grupo</v-btn>
            </Link>
        </div>

        <v-card>
            <v-data-table-server
                :headers="headers"
                :items="groups.data"
                :items-length="itemsLength"
                :items-per-page="groups.per_page"
                :page="groups.current_page"
                item-value="id"
            >
                <template #item.academic_level="{ item }">
                    {{ item.academic_level ? `${item.academic_level.level_code} — ${item.academic_level.level_name}` : '—' }}
                </template>
                <template #item.school_year="{ item }">
                    {{ item.school_year?.name || '—' }}
                </template>
                <template #item.capacity="{ item }">
                    {{ item.enrollments_count ?? 0 }} / {{ item.max_capacity }}
                </template>
                <template #item.is_active="{ item }">
                    <v-chip size="small" :color="item.is_active ? 'success' : 'secondary'" variant="tonal">
                        {{ item.is_active ? 'Activo' : 'Inactivo' }}
                    </v-chip>
                </template>
                <template #item.actions="{ item }">
                    <v-btn
                        icon="mdi-eye-outline"
                        size="small"
                        variant="text"
                        color="primary"
                        @click="router.visit(route('groups.show', item.id))"
                    />
                </template>
                <template #no-data>
                    <div class="text-center py-10 text-medium-emphasis">No hay grupos registrados.</div>
                </template>
            </v-data-table-server>
        </v-card>
    </AppLayout>
</template>
