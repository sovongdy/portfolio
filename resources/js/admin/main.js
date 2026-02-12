import { createApp } from 'vue';
import App from './App.vue';
import router from './router';
import { initCsrf } from './api';

async function boot() {
    await initCsrf();
    createApp(App).use(router).mount('#admin-app');
}

boot();
