import bootstrap from '@/bootstrap';
import { PlaylistRepository } from '@/repositories/PlaylistRepository';
import { makeTrackData } from '@/tests/fixtures';
import { describe, expect, it, vi } from 'vitest';

vi.mock('@/bootstrap', () => ({ default: { request: vi.fn() } }));

describe('PlaylistRepository', () => {
    it('maps the playlist info', async () => {
        vi.mocked(bootstrap.request).mockResolvedValue({
            data: { id: 'p/1', name: 'Mix', description: null, imageUrl: null, trackCount: 1, owner: null, isPublic: true, url: null },
        });

        const playlist = await new PlaylistRepository().getPlaylist('p/1');

        expect(bootstrap.request).toHaveBeenCalledWith(expect.objectContaining({ url: '/api/dashboard/playlists/p%2F1' }));
        expect(playlist.name).toBe('Mix');
    });

    it('fetches a batch with its offset and gives tracks their playlist position', async () => {
        vi.mocked(bootstrap.request).mockResolvedValue({
            data: { tracks: [makeTrackData(), makeTrackData()], total: 250, nextOffset: 300 },
        });

        const batch = await new PlaylistRepository().getTrackBatch('p1', 100);

        expect(bootstrap.request).toHaveBeenCalledWith(
            expect.objectContaining({ url: '/api/dashboard/playlists/p1/tracks', params: { offset: 100 } }),
        );
        expect(batch.total).toBe(250);
        expect(batch.nextOffset).toBe(300);
        expect(batch.tracks.map((track) => track.position)).toEqual([100, 101]);
    });
});
