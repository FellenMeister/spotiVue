import { authGuard } from '@/router/guards';
import { createRouter, createWebHistory } from 'vue-router';

const router = createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: '/',
            name: 'login',
            component: () => import('@/auth/screens/LoginScreen.vue'),
            meta: { guestOnly: true },
        },
        {
            path: '/dashboard',
            name: 'dashboard',
            component: () => import('@/dashboard/screens/DashboardScreen.vue'),
            meta: { requiresAuth: true },
        },
        {
            path: '/playlists/:id',
            name: 'playlist-detail',
            component: () => import('@/playlists/screens/PlaylistDetailScreen.vue'),
            meta: { requiresAuth: true },
        },
        {
            path: '/logged-out',
            name: 'logged-out',
            component: () => import('@/auth/screens/LoggedOutScreen.vue'),
            meta: { guestOnly: true },
        },
        { path: '/:pathMatch(.*)*', redirect: { name: 'login' } },
    ],
});

router.beforeEach(authGuard);

export default router;
