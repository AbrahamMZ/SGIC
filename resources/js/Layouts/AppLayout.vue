<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { useDisplay } from 'vuetify';
import type { AppPageProps, UserRole } from '@/types';

interface BreadcrumbItem {
    title: string;
    href?: string;
    disabled?: boolean;
}

interface NavItem {
    title: string;
    icon: string;
    href: string;
    roles: UserRole[];
}

const props = withDefaults(
    defineProps<{
        title?: string;
        breadcrumbs?: BreadcrumbItem[];
    }>(),
    {
        title: 'SIGC',
        breadcrumbs: () => [],
    },
);

const page = usePage<AppPageProps>();
const { mdAndUp } = useDisplay();
const drawer = ref(true);
const logoutForm = useForm({});

watch(
    mdAndUp,
    (value) => {
        drawer.value = value;
    },
    { immediate: true },
);

const user = computed(() => page.props.auth.user);
const flashSuccess = computed(() => page.props.flash.success ?? null);
const flashError = computed(() => page.props.flash.error ?? null);

const roleLabels: Record<UserRole, string> = {
    admin: 'Administrador',
    secretario: 'Secretario',
    catequista: 'Catequista',
    tesorera: 'Tesorera',
    padre: 'Padre',
};

const navItems = computed<NavItem[]>(() => {
    const role = user.value?.role;
    if (!role) {
        return [];
    }

    const items: NavItem[] = [
        {
            title: 'Dashboard',
            icon: 'mdi-view-dashboard-outline',
            href: '/dashboard',
            roles: ['admin', 'secretario', 'catequista', 'tesorera', 'padre'],
        },
        {
            title: 'Parroquias',
            icon: 'mdi-church',
            href: '/parishes',
            roles: ['admin'],
        },
        {
            title: 'Usuarios',
            icon: 'mdi-account-group-outline',
            href: '/users',
            roles: ['admin'],
        },
        {
            title: 'Estudiantes',
            icon: 'mdi-account-school-outline',
            href: '/students',
            roles: ['admin', 'secretario', 'catequista'],
        },
        {
            title: 'Inscripciones',
            icon: 'mdi-clipboard-text-outline',
            href: '/enrollments',
            roles: ['admin', 'secretario', 'tesorera'],
        },
        {
            title: 'Años lectivos',
            icon: 'mdi-calendar-clock-outline',
            href: '/school-years',
            roles: ['admin', 'secretario'],
        },
        {
            title: 'Grupos',
            icon: 'mdi-account-multiple-outline',
            href: '/groups',
            roles: ['admin', 'secretario', 'catequista'],
        },
        {
            title: 'Retícula',
            icon: 'mdi-calendar-text-outline',
            href: '/curriculum-schedules',
            roles: ['admin', 'secretario'],
        },
        {
            title: 'Calendario litúrgico',
            icon: 'mdi-calendar-month-outline',
            href: '/liturgical-calendar',
            roles: ['admin', 'secretario', 'catequista'],
        },
        {
            title: 'Asistencias',
            icon: 'mdi-clipboard-account-outline',
            href: '/attendance',
            roles: ['admin', 'secretario', 'catequista'],
        },
        {
            title: 'Escanear QR',
            icon: 'mdi-qrcode-scan',
            href: '/attendance/scan',
            roles: ['admin', 'secretario', 'catequista'],
        },
        {
            title: 'Kiosco QR',
            icon: 'mdi-qrcode',
            href: '/attendance/kiosk',
            roles: ['admin', 'secretario', 'catequista'],
        },
        {
            title: 'Mi QR',
            icon: 'mdi-qrcode-plus',
            href: '/attendance/my-qr',
            roles: ['padre'],
        },
        {
            title: 'Categorías',
            icon: 'mdi-shape-outline',
            href: '/evaluation-categories',
            roles: ['admin', 'secretario'],
        },
        {
            title: 'Evaluaciones',
            icon: 'mdi-clipboard-check-outline',
            href: '/evaluations',
            roles: ['admin', 'secretario', 'catequista'],
        },
        {
            title: 'Elegibilidad',
            icon: 'mdi-shield-check-outline',
            href: '/eligibility',
            roles: ['admin', 'secretario'],
        },
        {
            title: 'Recuperación',
            icon: 'mdi-restore',
            href: '/recovery',
            roles: ['admin', 'secretario', 'catequista'],
        },
        {
            title: 'Revisión especial',
            icon: 'mdi-account-tie-outline',
            href: '/special-review',
            roles: ['admin', 'secretario'],
        },
        {
            title: 'Sacramentos',
            icon: 'mdi-cross-outline',
            href: '/sacraments',
            roles: ['admin', 'secretario'],
        },
        {
            title: 'Conceptos financieros',
            icon: 'mdi-cash-multiple',
            href: '/finance/concepts',
            roles: ['admin', 'tesorera'],
        },
        {
            title: 'Transacciones',
            icon: 'mdi-receipt-text-outline',
            href: '/finance/transactions',
            roles: ['admin', 'tesorera'],
        },
        {
            title: 'Mantenimiento',
            icon: 'mdi-calendar-month',
            href: '/finance/maintenance',
            roles: ['admin', 'tesorera'],
        },
        {
            title: 'Caja',
            icon: 'mdi-cash-register',
            href: '/finance/cash-registers',
            roles: ['admin', 'tesorera'],
        },
        {
            title: 'Cooperativa',
            icon: 'mdi-store-outline',
            href: '/finance/store',
            roles: ['admin', 'tesorera'],
        },
    ];

    return items.filter((item) => item.roles.includes(role));
});

const userInitials = computed(() => {
    if (!user.value) {
        return '?';
    }

    const first = user.value.name?.charAt(0) ?? '';
    const last = user.value.last_name?.charAt(0) ?? '';

    return `${first}${last}`.toUpperCase() || 'U';
});

const breadcrumbItems = computed(() => {
    if (props.breadcrumbs.length > 0) {
        return props.breadcrumbs;
    }

    return [
        { title: 'Inicio', href: '/dashboard' },
        { title: props.title, disabled: true },
    ];
});

const isActive = (href: string): boolean => {
    if (href === '/dashboard') {
        return page.url === '/dashboard' || page.url.startsWith('/dashboard?');
    }

    return page.url === href || page.url.startsWith(`${href}/`);
};

const logout = (): void => {
    logoutForm.post('/logout');
};
</script>

<template>
    <v-app class="sgic-app">
        <Head :title="title" />

        <v-navigation-drawer
            v-model="drawer"
            :temporary="!mdAndUp"
            :permanent="mdAndUp"
            color="surface"
            width="280"
            class="sgic-drawer"
        >
            <div class="px-4 py-5 d-flex align-center ga-3">
                <v-avatar color="primary" size="40" rounded="lg">
                    <v-icon icon="mdi-church" color="white" />
                </v-avatar>
                <div>
                    <div class="text-subtitle-1 font-weight-bold text-primary">SIGC</div>
                    <div class="text-caption text-medium-emphasis">Gestión parroquial</div>
                </div>
            </div>

            <v-list nav density="comfortable" class="px-2">
                <Link
                    v-for="item in navItems"
                    :key="item.title"
                    :href="item.href"
                    class="text-decoration-none"
                >
                    <v-list-item
                        :active="isActive(item.href)"
                        color="primary"
                        rounded="lg"
                        :prepend-icon="item.icon"
                        :title="item.title"
                    />
                </Link>
            </v-list>
        </v-navigation-drawer>

        <v-app-bar flat border color="surface" class="px-2">
            <v-app-bar-nav-icon
                v-if="!mdAndUp"
                aria-label="Abrir menú"
                @click="drawer = !drawer"
            />

            <v-toolbar-title class="text-h6 font-weight-medium">
                {{ title }}
            </v-toolbar-title>

            <v-spacer />

            <div v-if="user" class="d-flex align-center ga-3 pe-2">
                <div class="text-end d-none d-sm-block">
                    <div class="text-body-2 font-weight-medium">
                        {{ user.name }} {{ user.last_name }}
                    </div>
                    <div class="text-caption text-medium-emphasis">
                        {{ roleLabels[user.role] }}
                    </div>
                </div>
                <v-avatar color="primary" size="36">
                    <span class="text-caption text-white">{{ userInitials }}</span>
                </v-avatar>
                <v-btn
                    variant="text"
                    color="primary"
                    prepend-icon="mdi-logout"
                    :loading="logoutForm.processing"
                    @click="logout"
                >
                    Salir
                </v-btn>
            </div>
        </v-app-bar>

        <v-main>
            <v-container fluid class="py-6 px-4 px-md-6">
                <v-breadcrumbs
                    :items="breadcrumbItems"
                    class="px-0 pt-0 pb-4"
                    density="compact"
                >
                    <template #divider>
                        <v-icon icon="mdi-chevron-right" size="small" />
                    </template>
                </v-breadcrumbs>

                <v-alert
                    v-if="flashSuccess"
                    type="success"
                    variant="tonal"
                    class="mb-4"
                    closable
                >
                    {{ flashSuccess }}
                </v-alert>

                <v-alert
                    v-if="flashError"
                    type="error"
                    variant="tonal"
                    class="mb-4"
                    closable
                >
                    {{ flashError }}
                </v-alert>

                <slot />
            </v-container>
        </v-main>
    </v-app>
</template>

<style scoped>
.sgic-app {
    background: #f3f4f6;
}

.sgic-drawer {
    border-inline-end: 1px solid rgba(15, 23, 42, 0.08);
}
</style>
