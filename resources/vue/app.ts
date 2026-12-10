import './bootstrap';
import App from '@/App.vue';
import vuetify from '@/plugins/vuetify';
import router from '@/router';
import { createPinia } from 'pinia';
import { createApp } from 'vue';

createApp(App).use(createPinia()).use(vuetify).use(router).mount('#app');
