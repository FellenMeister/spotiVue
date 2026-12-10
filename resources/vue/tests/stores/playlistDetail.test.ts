import { usePlaylistDetailStore } from '@/playlists/stores/usePlaylistDetailStore';
import { PlaylistRepository } from '@/repositories/PlaylistRepository';
import { makeBatch, makePlaylist, makeTrackData } from '@/tests/fixtures';
import { createPinia, setActivePinia } from 'pinia';
import { beforeEach, describe, expect, it, vi } from 'vitest';

vi.mock('@/bootstrap', () => ({ default: { request: vi.fn() } }));

const tracks = [
    makeTrackData({ id: 'a', title: 'Alpha', artists: ['X'], genres: ['rock'], decade: '1990s', moods: ['energetic'] }),
    makeTrackData({ id: 'b', title: 'Beta', artists: ['Y'], genres: ['lofi'], decade: '2010s', moods: ['chill'] }),
    makeTrackData({ id: 'c', title: 'Gamma', artists: ['Z'], genres: ['lofi', 'rock'], decade: null, moods: [] }),
    makeTrackData({ id: 'd', title: 'Alpha!', artists: ['x'], genres: [], decade: '1990s', moods: [] }),
    makeTrackData({ id: 'a', title: 'Alpha', artists: ['X'] }),
];

async function loadedStore() {
    vi.spyOn(PlaylistRepository.prototype, 'getPlaylist').mockResolvedValue(makePlaylist());
    vi.spyOn(PlaylistRepository.prototype, 'getTrackBatch').mockResolvedValue(makeBatch(tracks, 5, null));
    const store = usePlaylistDetailStore();
    await store.load('p1');

    return store;
}

beforeEach(() => {
    setActivePinia(createPinia());
    vi.restoreAllMocks();
});

describe('usePlaylistDetailStore', () => {
    it('loads the playlist and exposes filter options', async () => {
        const store = await loadedStore();

        expect(store.tracks).toHaveLength(5);
        expect(store.progress).toBe(100);
        expect(store.fullyLoaded).toBe(true);
        expect(store.genreOptions).toEqual(['lofi', 'rock']);
        expect(store.decadeOptions).toEqual(['1990s', '2010s']);
        expect(store.moodOptions).toEqual(['chill', 'energetic']);
    });

    it('filters by genre, decade, mood and search', async () => {
        const store = await loadedStore();

        store.selectedGenres = ['lofi'];
        expect(store.filteredTracks.map((t) => t.id)).toEqual(['b', 'c']);

        store.selectedDecades = ['2010s'];
        expect(store.filteredTracks.map((t) => t.id)).toEqual(['b']);

        store.resetFilters();
        store.selectedMoods = ['chill'];
        expect(store.filteredTracks.map((t) => t.id)).toEqual(['b']);

        store.resetFilters();
        store.search = 'gam';
        expect(store.filteredTracks.map((t) => t.id)).toEqual(['c']);
    });

    it('finds duplicates by track id and by normalized title and artist', async () => {
        const store = await loadedStore();

        // a (twice, same id) and d ("Alpha!" by "x" matches "Alpha" by "X").
        expect(store.duplicateKeys.size).toBe(3);

        store.duplicatesOnly = true;
        expect(store.filteredTracks.map((t) => t.id)).toEqual(['a', 'd', 'a']);
    });

    it('shows tracks and a percentage while the batches are still arriving', async () => {
        vi.spyOn(PlaylistRepository.prototype, 'getPlaylist').mockResolvedValue(makePlaylist());
        let releaseSecond: () => void = () => {};
        const getBatch = vi.spyOn(PlaylistRepository.prototype, 'getTrackBatch')
            .mockResolvedValueOnce(makeBatch(tracks.slice(0, 2), 4, 2))
            .mockImplementationOnce(() => new Promise((resolve) => {
                releaseSecond = () => resolve(makeBatch(tracks.slice(2, 4), 4, null, 2));
            }));
        const store = usePlaylistDetailStore();

        const loading = store.load('p1');
        await vi.waitFor(() => expect(getBatch).toHaveBeenCalledTimes(2));

        expect(store.loading).toBe(true);
        expect(store.tracks).toHaveLength(2);
        expect(store.progress).toBe(50);

        releaseSecond();
        await loading;

        expect(store.loading).toBe(false);
        expect(store.tracks).toHaveLength(4);
        expect(store.progress).toBe(100);
        expect(getBatch).toHaveBeenNthCalledWith(2, 'p1', 2);
    });

    it('keeps the fetched tracks on a failing batch and resumes on retry', async () => {
        vi.spyOn(PlaylistRepository.prototype, 'getPlaylist').mockResolvedValue(makePlaylist());
        const getBatch = vi.spyOn(PlaylistRepository.prototype, 'getTrackBatch')
            .mockResolvedValueOnce(makeBatch(tracks.slice(0, 2), 4, 2))
            .mockRejectedValueOnce(new Error('network'))
            .mockResolvedValueOnce(makeBatch(tracks.slice(2, 4), 4, null, 2));
        const store = usePlaylistDetailStore();

        await store.load('p1');

        expect(store.error).not.toBeNull();
        expect(store.tracks).toHaveLength(2);

        await store.retry('p1');

        expect(store.error).toBeNull();
        expect(store.tracks).toHaveLength(4);
        expect(getBatch).toHaveBeenLastCalledWith('p1', 2);
    });

    it('does not mix in tracks of a replaced load', async () => {
        vi.spyOn(PlaylistRepository.prototype, 'getPlaylist').mockResolvedValue(makePlaylist());
        let releaseFirst: () => void = () => {};
        vi.spyOn(PlaylistRepository.prototype, 'getTrackBatch')
            .mockImplementationOnce(() => new Promise((resolve) => {
                releaseFirst = () => resolve(makeBatch(tracks.slice(0, 2), 2, null));
            }))
            .mockResolvedValueOnce(makeBatch(tracks.slice(2, 3), 1, null));
        const store = usePlaylistDetailStore();

        const first = store.load('old');
        await vi.waitFor(() => expect(PlaylistRepository.prototype.getTrackBatch).toHaveBeenCalledTimes(1));
        await store.load('new');
        releaseFirst();
        await first;

        expect(store.tracks.map((t) => t.id)).toEqual(['c']);
    });
});
