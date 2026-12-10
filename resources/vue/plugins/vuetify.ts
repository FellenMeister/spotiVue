import '@mdi/font/css/materialdesignicons.css';
import 'vuetify/styles';
import { createVuetify } from 'vuetify';

export default createVuetify({
    theme: {
        defaultTheme: 'spotify',
        themes: {
            spotify: {
                dark: true,
                colors: {
                    background: '#121212',
                    surface: '#181818',
                    'surface-variant': '#282828',
                    primary: '#1DB954',
                    secondary: '#B3B3B3',
                },
            },
        },
    },
});
