<script setup lang="ts">
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { Paginated } from '@/types';

interface ScheduleRow {
    id: number;
    title: string;
    is_active: boolean;
    items_count?: number;
    parish?: { name: string } | null;
    school_year?: { name: string } | null;
    academic_level?: { level_name: string; level_code: string } | null;
}

const props = defineProps<{
    schedules: Paginated<ScheduleRow>;
    canManage: boolean;
}>();

const headers = [
    { title: 'Título', key: 'title' },
    { title: 'Nivel', key: 'academic_level' },
    { title: 'Año', key: 'school_year' },
    { title: 'Ítems', key: 'items_count', sortable: false },
    { title: 'Estado', key: 'is_active', sortable: false },
    { title: 'Acciones', key: 'actions', sortable: false },
];

const itemsLength = computed(() => props.schedules.total);
</script>

<template>
    <AppLayout title="Retícula">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Retícula</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Cronograma por nivel y materialización al calendario
                </p>
            </div>
            <Link v-if="canManage" :href="route('curriculum-schedules.create')" class="text-decoration-none">
                <v-btn color="primary" prepend-icon="mdi-plus">Nueva retícula</v-btn>
            </Link>
        </div>

        <v-card>
            <v-data-table-server
                :headers="headers"
                :items="schedules.data"
                :items-length="itemsLength"
                :items-per-page="schedules.per_page"
                :page="schedules.current_page"
                item-value="id"
            >
                <template #item.academic_level="{ item }">
                    {{ item.academic_level ? `${item.academic_level.level_code} — ${item.academic_level.level_name}` : '—' }}
                </template>
                <template #item.school_year="{ item }">
                    {{ item.school_year?.name || '—' }}
                </template>
                <template #item.items_count="{ item }">
                    {{ item.items_count ?? 0 }}
                </template>
                <template #item.is_active="{ item }">
                    <v-chip size="small" :color="item.is_active ? 'success' : 'secondary'" variant="tonal">
                        {{ item.is_active ? 'Activa' : 'Inactiva' }}
                    </v-chip>
                </template>
                <template #item.actions="{ item }">
                    <v-btn
                        icon="mdi-eye-outline"
                        size="small"
                        variant="text"
                        color="primary"
                        @click="router.visit(route('curriculum-schedules.show', item.id))"
                    />
                </template>
            </v-data-table-server>
        </v-card>
    </AppLayout>
</template>
