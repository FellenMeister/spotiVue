import { useAuthStore } from '@/auth/stores/useAuthStore';
import type { RouteLocationNormalized, RouteLocationRaw } from 'vue-router';

declare module 'vue-router' {
    interface RouteMeta {
        requiresAuth?: boolean;
        guestOnly?: boolean;
    }
}

/**
 * Protected routes need a Spotify session, guest routes (login, logged out) are skipped when logged in.
 * Returns undefined to continue the navigation.
 */
export async function authGuard(to: RouteLocationNormalized): Promise<RouteLocationRaw | undefined> {
    const authenticated = await useAuthStore().fetchStatus();

    if (to.meta.requiresAuth && !authenticated) {
        return { name: 'login' };
    }

    if (to.meta.guestOnly && authenticated) {
        return { name: 'dashboard' };
    }

    return undefined;
}
