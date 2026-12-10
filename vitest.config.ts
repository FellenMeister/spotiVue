import vue from '@vitejs/plugin-vue';
import { fileURLToPath } from 'node:url';
import vuetify from 'vite-plugin-vuetify';
import { defineConfig } from 'vitest/config';

export default defineConfig({
    plugins: [vue(), vuetify({ autoImport: true })],
    resolve: {
        alias: { '@': fileURLToPath(new URL('./resources/vue', import.meta.url)) },
    },
    test: {
        environment: 'jsdom',
        include: ['resources/vue/tests/**/*.test.ts'],
        server: { deps: { inline: ['vuetify'] } },
    },
});
