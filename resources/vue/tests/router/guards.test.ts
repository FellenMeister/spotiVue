import { useAuthStore } from '@/auth/stores/useAuthStore';
import { authGuard } from '@/router/guards';
import { createPinia, setActivePinia } from 'pinia';
import type { RouteLocationNormalized } from 'vue-router';
import { beforeEach, describe, expect, it, vi } from 'vitest';

vi.mock('@/bootstrap', () => ({ default: { request: vi.fn() } }));

function route(meta: RouteLocationNormalized['meta']): RouteLocationNormalized {
    return { meta } as RouteLocationNormalized;
}

beforeEach(() => {
    setActivePinia(createPinia());
});

describe('authGuard', () => {
    it('sends guests away from protected routes', async () => {
        useAuthStore().authenticated = false;

        expect(await authGuard(route({ requiresAuth: true }))).toEqual({ name: 'login' });
    });

    it('sends logged-in users away from guest-only routes', async () => {
        useAuthStore().authenticated = true;

        expect(await authGuard(route({ guestOnly: true }))).toEqual({ name: 'dashboard' });
    });

    it('lets matching navigations through', async () => {
        const store = useAuthStore();
        store.authenticated = true;
        expect(await authGuard(route({ requiresAuth: true }))).toBeUndefined();

        store.authenticated = false;
        expect(await authGuard(route({ guestOnly: true }))).toBeUndefined();
    });
});
