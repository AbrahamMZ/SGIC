<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps<{
    group: { id: number; name: string; max_capacity: number; is_active: boolean };
}>();

const form = useForm({
    name: props.group.name,
    max_capacity: props.group.max_capacity,
    is_active: props.group.is_active,
});

const submit = (): void => {
    form.put(route('groups.update', props.group.id));
};
</script>

<template>
    <AppLayout title="Editar grupo">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <h1 class="text-h4 font-weight-bold text-primary mb-0">Editar grupo</h1>
            <Link :href="route('groups.show', group.id)" class="text-decoration-none">
                <v-btn variant="tonal" prepend-icon="mdi-arrow-left">Volver</v-btn>
            </Link>
        </div>
        <v-card max-width="640">
            <v-card-text>
                <v-form @submit.prevent="submit">
                    <v-text-field v-model="form.name" label="Nombre" :error-messages="form.errors.name" class="mb-3" />
                    <v-text-field
                        v-model.number="form.max_capacity"
                        label="Cupo máximo"
                        type="number"
                        :error-messages="form.errors.max_capacity"
                        class="mb-3"
                    />
                    <v-btn type="submit" color="primary" :loading="form.processing">Actualizar</v-btn>
                </v-form>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
