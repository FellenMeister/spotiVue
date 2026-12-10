import axios from '@/bootstrap';
import { Playlist } from '@/models/Playlist';
import { Profile } from '@/models/Profile';
import { AuthRepository } from '@/repositories/AuthRepository';
import { DashboardRepository } from '@/repositories/DashboardRepository';
import { beforeEach, describe, expect, it, vi } from 'vitest';

vi.mock('@/bootstrap', () => ({ default: { request: vi.fn() } }));

const request = vi.mocked(axios.request);

beforeEach(() => {
    request.mockReset();
});

describe('AbstractRepository (through AuthRepository)', () => {
    it('sends data as query params for get and as body otherwise', async () => {
        request.mockResolvedValue({ data: { authenticated: true } });
        const repository = new AuthRepository();

        await repository.getStatus();
        await repository.logout();

        expect(request).toHaveBeenNthCalledWith(1, { url: '/api/auth/status', method: 'get', params: {} });
        expect(request).toHaveBeenNthCalledWith(2, { url: '/api/auth/logout', method: 'post', data: {} });
    });

    it('returns the authenticated flag', async () => {
        request.mockResolvedValue({ data: { authenticated: false } });

        expect(await new AuthRepository().getStatus()).toBe(false);
    });
});

describe('DashboardRepository', () => {
    it('maps the profile to a model', async () => {
        request.mockResolvedValue({ data: { id: 'leslie', displayName: 'Leslie' } });

        const profile = await new DashboardRepository().getProfile();

        expect(profile).toBeInstanceOf(Profile);
        expect(profile.displayName).toBe('Leslie');
    });

    it('maps playlists to models', async () => {
        request.mockResolvedValue({ data: [{ id: 'p1', name: 'Chill' }, { id: 'p2', name: 'Focus' }] });

        const playlists = await new DashboardRepository().getPlaylists();

        expect(playlists).toHaveLength(2);
        expect(playlists[0]).toBeInstanceOf(Playlist);
        expect(playlists[1].name).toBe('Focus');
    });
});
