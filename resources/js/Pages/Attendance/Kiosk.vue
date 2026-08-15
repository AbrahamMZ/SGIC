<script setup lang="ts">
import { computed, onBeforeUnmount, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

interface StudentOption {
    id: number;
    first_name: string;
    last_name: string;
    second_last_name?: string | null;
}

interface EventOption {
    id: number;
    event_name: string;
    event_date: string;
}

const props = defineProps<{
    students: StudentOption[];
    events: EventOption[];
    ttlMinutes: number;
}>();

const studentId = ref(props.students[0]?.id ?? null);
const payload = ref<string | null>(null);
const issuing = ref(false);
const errorMessage = ref<string | null>(null);
const secondsLeft = ref(0);
let countdown: number | undefined;

const studentOptions = computed(() =>
    props.students.map((student) => ({
        title: [student.first_name, student.last_name, student.second_last_name].filter(Boolean).join(' '),
        value: student.id,
    })),
);

const qrImage = computed(() => {
    if (!payload.value) {
        return null;
    }

    return `https://api.qrserver.com/v1/create-qr-code/?size=280x280&data=${encodeURIComponent(payload.value)}`;
});

const csrfToken = (): string =>
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

const clearCountdown = (): void => {
    if (countdown !== undefined) {
        window.clearInterval(countdown);
        countdown = undefined;
    }
};

const startCountdown = (iso: string): void => {
    clearCountdown();
    const tick = (): void => {
        secondsLeft.value = Math.max(0, Math.floor((Date.parse(iso) - Date.now()) / 1000));
        if (secondsLeft.value <= 0) {
            clearCountdown();
        }
    };
    tick();
    countdown = window.setInterval(tick, 1000);
};

const issue = async (): Promise<void> => {
    if (!studentId.value) {
        return;
    }

    issuing.value = true;
    errorMessage.value = null;

    try {
        const response = await fetch(route('attendance.qr.issue'), {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ student_id: studentId.value }),
        });
        const body = await response.json();

        if (!response.ok) {
            const first = body.message ?? body.errors?.student_id?.[0] ?? 'No se pudo generar el QR.';
            errorMessage.value = String(first);
            return;
        }

        payload.value = body.payload;
        startCountdown(body.expires_at);
    } catch {
        errorMessage.value = 'Error de red al generar el QR.';
    } finally {
        issuing.value = false;
    }
};

onBeforeUnmount(() => {
    clearCountdown();
});
</script>

<template>
    <AppLayout title="Kiosco QR">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Kiosco QR</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Emita un QR temporal ({{ ttlMinutes }} min) para el estudiante seleccionado.
                </p>
            </div>
            <Link :href="route('attendance.scan')" class="text-decoration-none">
                <v-btn variant="tonal" prepend-icon="mdi-qrcode-scan">Ir a escanear</v-btn>
            </Link>
        </div>

        <v-card max-width="560">
            <v-card-text class="d-flex flex-column ga-4">
                <v-select
                    v-model="studentId"
                    :items="studentOptions"
                    label="Estudiante"
                    :disabled="!students.length"
                    hide-details="auto"
                />
                <v-btn color="primary" :loading="issuing" :disabled="!studentId" @click="issue">
                    Generar QR temporal
                </v-btn>
                <v-alert v-if="errorMessage" type="error" variant="tonal" density="compact">
                    {{ errorMessage }}
                </v-alert>
                <div v-if="qrImage" class="text-center">
                    <img :src="qrImage" alt="Código QR de asistencia" width="280" height="280">
                    <div class="text-body-2 mt-2">
                        Expira en {{ secondsLeft }} s
                    </div>
                </div>
            </v-card-text>
        </v-card>
    </AppLayout>
</template>
