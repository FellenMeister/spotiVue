import { useAuthStore } from '@/auth/stores/useAuthStore';
import { useDashboardStore } from '@/dashboard/stores/useDashboardStore';
import { Playlist } from '@/models/Playlist';
import { Profile } from '@/models/Profile';
import { AuthRepository } from '@/repositories/AuthRepository';
import { DashboardRepository } from '@/repositories/DashboardRepository';
import { AxiosError } from 'axios';
import { createPinia, setActivePinia } from 'pinia';
import { beforeEach, describe, expect, it, vi } from 'vitest';

vi.mock('@/bootstrap', () => ({ default: { request: vi.fn() } }));

beforeEach(() => {
    setActivePinia(createPinia());
    vi.restoreAllMocks();
});

describe('useAuthStore', () => {
    it('fetches the status once and caches it', async () => {
        const getStatus = vi.spyOn(AuthRepository.prototype, 'getStatus').mockResolvedValue(true);
        const store = useAuthStore();

        expect(await store.fetchStatus()).toBe(true);
        expect(await store.fetchStatus()).toBe(true);

        expect(getStatus).toHaveBeenCalledTimes(1);
    });

    it('treats a failing status call as logged out', async () => {
        vi.spyOn(AuthRepository.prototype, 'getStatus').mockRejectedValue(new Error('network'));

        expect(await useAuthStore().fetchStatus()).toBe(false);
    });

    it('is logged out after logout, even when the call fails', async () => {
        vi.spyOn(AuthRepository.prototype, 'getStatus').mockResolvedValue(true);
        vi.spyOn(AuthRepository.prototype, 'logout').mockRejectedValue(new Error('network'));
        const store = useAuthStore();
        await store.fetchStatus();

        await expect(store.logout()).rejects.toThrow('network');

        expect(store.authenticated).toBe(false);
    });
});

describe('useDashboardStore', () => {
    it('loads the profile and playlists', async () => {
        vi.spyOn(DashboardRepository.prototype, 'getProfile').mockResolvedValue(
            new Profile({
                id: 'leslie', displayName: 'Leslie', email: null, country: null,
                product: null, followers: null, imageUrl: null, profileUrl: null,
            }),
        );
        vi.spyOn(DashboardRepository.prototype, 'getPlaylists').mockResolvedValue([
            new Playlist({
                id: 'p1', name: 'Chill', description: null, imageUrl: null,
                trackCount: 1, owner: null, isPublic: false, url: null,
            }),
        ]);
        const store = useDashboardStore();

        await store.load();

        expect(store.profile?.displayName).toBe('Leslie');
        expect(store.playlists).toHaveLength(1);
        expect(store.error).toBeNull();
        expect(store.loading).toBe(false);
    });

    it('marks the session as ended on a 401', async () => {
        const unauthorized = new AxiosError('Unauthorized', 'ERR_BAD_REQUEST', undefined, undefined, {
            status: 401, statusText: 'Unauthorized', data: {}, headers: {}, config: { headers: {} } as never,
        });
        vi.spyOn(DashboardRepository.prototype, 'getProfile').mockRejectedValue(unauthorized);
        vi.spyOn(DashboardRepository.prototype, 'getPlaylists').mockResolvedValue([]);
        const authStore = useAuthStore();
        authStore.authenticated = true;
        const store = useDashboardStore();

        await store.load();

        expect(authStore.authenticated).toBe(false);
        expect(store.error).not.toBeNull();
    });
});
