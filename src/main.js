import { createApp } from 'vue';
import './assets/main.css';
import App from './App.vue';
import 'bootstrap';
import toast from 'vue-toastification';
import router from './router';

import 'bootstrap/dist/css/bootstrap.css';
import 'vue-toastification/dist/index.css';

const app = createApp(App);
app.use(toast);
app.use(router);
app.mount('#app');
