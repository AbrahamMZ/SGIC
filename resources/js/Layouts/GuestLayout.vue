<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

withDefaults(
    defineProps<{
        title?: string;
    }>(),
    {
        title: 'SIGC',
    },
);
</script>

<template>
    <v-app class="guest-app">
        <Head :title="title" />
        <v-main>
            <div class="guest-shell">
                <slot />
            </div>
        </v-main>
    </v-app>
</template>

<style scoped>
.guest-app {
    background: linear-gradient(160deg, #1e3a8a 0%, #1e40af 45%, #334155 100%);
    min-height: 100vh;
}

.guest-shell {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1.5rem;
}
</style>
