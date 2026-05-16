import { createRouter, createWebHistory } from 'vue-router';
import index from './pages/index.vue';
import thankyou from './pages/thankyou.vue';
import invalid from './pages/invalid.vue';
import checkout from './pages/checkout.vue';

const routes = [
    {
        path: '/',
        redirect: '/index',
    },
    {
        path: '/index',
        name: 'index',
        component: index,
    },
    {
        path: '/checkout',
        name: 'checkout',
        component: checkout,
    },
    {
        path: '/thankyou',
        name: 'Thankyou',
        component: thankyou,
    },
    {
        path: '/invalid',
        name: 'invalid',
        component: invalid,
    },
];

const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes,
});

export default router;
