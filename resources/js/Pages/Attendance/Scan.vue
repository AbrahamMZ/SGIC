<script setup lang="ts">
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { Html5Qrcode } from 'html5-qrcode';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { AppPageProps, LiturgicalEvent } from '@/types';

type ScanEvent = Pick<
    LiturgicalEvent,
    | 'id'
    | 'event_name'
    | 'event_type'
    | 'event_date'
    | 'start_time'
    | 'end_time'
    | 'location'
    | 'gps_lat'
    | 'gps_lng'
    | 'gps_radius_meters'
    | 'parish_id'
    | 'max_attendance_points'
>;

const props = defineProps<{
    events: ScanEvent[];
    statuses: string[];
}>();

const page = usePage<AppPageProps>();
const eventId = ref(props.events[0] ? String(props.events[0].id) : '');
const scanning = ref(false);
const processing = ref(false);
const cameraError = ref<string | null>(null);
const lastMessage = ref<string | null>(null);
const lastError = ref<string | null>(null);
const sessionCount = ref(0);
const gps = ref<{ lat: number; lng: number } | null>(null);
const gpsError = ref<string | null>(null);
const scannerRegionId = 'attendance-qr-reader';

let html5QrCode: Html5Qrcode | null = null;
let lastScannedCode: string | null = null;
let lastScannedAt = 0;

const selectedEvent = computed(() =>
    props.events.find((e) => String(e.id) === eventId.value) ?? null,
);

const eventOptions = computed(() =>
    props.events.map((e) => ({
        title: `${e.event_name} — ${e.event_date}`,
        value: String(e.id),
    })),
);

const captureGps = (): void => {
    if (!navigator.geolocation) {
        gpsError.value = 'Este dispositivo no soporta geolocalización.';
        return;
    }

    navigator.geolocation.getCurrentPosition(
        (pos) => {
            gps.value = {
                lat: pos.coords.latitude,
                lng: pos.coords.longitude,
            };
            gpsError.value = null;
        },
        () => {
            gpsError.value = 'No se pudo obtener la ubicación. Active el GPS.';
        },
        { enableHighAccuracy: true, timeout: 10000 },
    );
};

const stopScanner = async (): Promise<void> => {
    if (html5QrCode?.isScanning) {
        await html5QrCode.stop();
    }
    scanning.value = false;
};

const registerFromQr = async (rawValue: string): Promise<void> => {
    if (processing.value || !eventId.value) {
        return;
    }

    const now = Date.now();
    if (rawValue === lastScannedCode && now - lastScannedAt < 4000) {
        return;
    }
    lastScannedCode = rawValue;
    lastScannedAt = now;
    processing.value = true;
    lastError.value = null;
    lastMessage.value = null;

    const parsed = parseScannedPayload(rawValue);
    const url = parsed.token ? route('attendance.qr.record') : route('attendance.register');
    const body = parsed.token
        ? {
              event_id: Number(eventId.value),
              token: parsed.token,
              attendance_status: 'present',
              gps_lat: gps.value?.lat ?? null,
              gps_lng: gps.value?.lng ?? null,
              device_id: navigator.userAgent.slice(0, 255),
          }
        : {
              event_id: Number(eventId.value),
              qr_code: parsed.qr_code,
              attendance_status: 'present',
              gps_lat: gps.value?.lat ?? null,
              gps_lng: gps.value?.lng ?? null,
              device_id: navigator.userAgent.slice(0, 255),
          };

    try {
        await router.post(url, body, {
            preserveScroll: true,
            onSuccess: () => {
                sessionCount.value += 1;
                lastMessage.value = page.props.flash.success ?? 'Asistencia registrada.';
            },
            onError: (errors) => {
                const first = Object.values(errors)[0];
                lastError.value = Array.isArray(first) ? first[0] : String(first ?? 'Error al registrar.');
            },
            onFinish: () => {
                processing.value = false;
            },
        });
    } catch {
        processing.value = false;
        lastError.value = 'Error de red al registrar la asistencia.';
    }
};

const parseScannedPayload = (raw: string): { token?: string; qr_code?: string } => {
    const trimmed = raw.trim();

    if (trimmed.startsWith('SGIC-ATT:')) {
        return { token: trimmed };
    }

    try {
        const parsed = JSON.parse(trimmed) as { token?: string; kind?: string };
        if (parsed?.token) {
            return { token: parsed.token };
        }
    } catch {
        // Permanent student QR codes are plain strings.
    }

    return { qr_code: trimmed };
};

const startScanner = async (): Promise<void> => {
    cameraError.value = null;
    lastError.value = null;

    if (!eventId.value) {
        cameraError.value = 'Seleccione un evento antes de escanear.';
        return;
    }

    captureGps();
    await nextTick();

    try {
        if (!html5QrCode) {
            html5QrCode = new Html5Qrcode(scannerRegionId);
        }

        await html5QrCode.start(
            { facingMode: 'environment' },
            { fps: 8, qrbox: { width: 240, height: 240 } },
            (decodedText) => {
                void registerFromQr(decodedText.trim());
            },
            () => undefined,
        );
        scanning.value = true;
    } catch {
        cameraError.value =
            'No se pudo acceder a la cámara. Verifique permisos del navegador.';
        scanning.value = false;
    }
};

watch(eventId, () => {
    lastScannedCode = null;
    lastMessage.value = null;
    lastError.value = null;
});

onMounted(() => {
    captureGps();
});

onBeforeUnmount(() => {
    void stopScanner();
});
</script>

<template>
    <AppLayout title="Escanear QR">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <h1 class="text-h4 font-weight-bold text-primary mb-1">Escanear QR</h1>
                <p class="text-body-2 text-medium-emphasis mb-0">
                    Apunte la cámara al código del estudiante. Se valida GPS si el evento lo tiene.
                </p>
            </div>
            <v-btn variant="tonal" :href="route('attendance.index')" prepend-icon="mdi-arrow-left">
                Volver al listado
            </v-btn>
        </div>

        <v-row>
            <v-col cols="12" md="5">
                <v-card class="mb-4">
                    <v-card-title>Sesión</v-card-title>
                    <v-card-text class="d-flex flex-column ga-3">
                        <v-select
                            v-model="eventId"
                            :items="eventOptions"
                            label="Evento"
                            :disabled="!events.length"
                            hide-details="auto"
                        />
                        <div v-if="selectedEvent" class="text-body-2 text-medium-emphasis">
                            <div>Tipo: {{ selectedEvent.event_type }}</div>
                            <div v-if="selectedEvent.location">Lugar: {{ selectedEvent.location }}</div>
                            <div>
                                Radio GPS:
                                {{ selectedEvent.gps_radius_meters ?? 50 }} m
                                <span v-if="!selectedEvent.gps_lat"> (sin coordenadas)</span>
                            </div>
                        </div>
                        <v-alert v-if="!events.length" type="warning" variant="tonal" density="compact">
                            No hay eventos activos disponibles.
                        </v-alert>
                        <div class="d-flex ga-2 flex-wrap">
                            <v-btn
                                v-if="!scanning"
                                color="primary"
                                prepend-icon="mdi-camera"
                                :disabled="!eventId"
                                @click="startScanner"
                            >
                                Iniciar cámara
                            </v-btn>
                            <v-btn
                                v-else
                                color="error"
                                variant="tonal"
                                prepend-icon="mdi-stop"
                                @click="stopScanner"
                            >
                                Detener
                            </v-btn>
                            <v-btn variant="text" prepend-icon="mdi-crosshairs-gps" @click="captureGps">
                                Actualizar GPS
                            </v-btn>
                        </div>
                        <div class="text-body-2">
                            Registradas en esta sesión:
                            <strong>{{ sessionCount }}</strong>
                        </div>
                        <div v-if="gps" class="text-caption text-medium-emphasis">
                            GPS: {{ gps.lat.toFixed(6) }}, {{ gps.lng.toFixed(6) }}
                        </div>
                        <v-alert v-if="gpsError" type="warning" variant="tonal" density="compact">
                            {{ gpsError }}
                        </v-alert>
                        <v-alert v-if="cameraError" type="error" variant="tonal" density="compact">
                            {{ cameraError }}
                        </v-alert>
                        <v-alert v-if="lastMessage" type="success" variant="tonal" density="compact">
                            {{ lastMessage }}
                        </v-alert>
                        <v-alert v-if="lastError" type="error" variant="tonal" density="compact">
                            {{ lastError }}
                        </v-alert>
                        <v-progress-linear v-if="processing" indeterminate color="primary" />
                    </v-card-text>
                </v-card>
            </v-col>
            <v-col cols="12" md="7">
                <v-card>
                    <v-card-title>Cámara</v-card-title>
                    <v-card-text>
                        <div :id="scannerRegionId" class="qr-reader" />
                        <p v-if="!scanning" class="text-medium-emphasis text-center mt-4 mb-0">
                            Pulse «Iniciar cámara» para comenzar el escaneo.
                        </p>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>
    </AppLayout>
</template>

<style scoped>
.qr-reader {
    min-height: 280px;
    overflow: hidden;
    border-radius: 12px;
    background: #0f172a0d;
}
</style>
