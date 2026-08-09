import '@mdi/font/css/materialdesignicons.css';
import 'vuetify/styles';
import { createVuetify } from 'vuetify';
import { aliases, mdi } from 'vuetify/iconsets/mdi';

export default createVuetify({
    theme: {
        defaultTheme: 'sgicLight',
        themes: {
            sgicLight: {
                dark: false,
                colors: {
                    primary: '#1e40af',
                    secondary: '#64748b',
                    success: '#059669',
                    info: '#0284c7',
                    warning: '#d97706',
                    error: '#dc2626',
                    background: '#f3f4f6',
                    surface: '#ffffff',
                },
            },
        },
    },
    icons: {
        defaultSet: 'mdi',
        aliases,
        sets: {
            mdi,
        },
    },
    defaults: {
        VBtn: {
            rounded: 'lg',
        },
        VCard: {
            rounded: 'lg',
            elevation: 1,
        },
    },
});
