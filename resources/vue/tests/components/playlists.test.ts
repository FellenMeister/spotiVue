import PlaylistCard from '@/dashboard/components/PlaylistCard.vue';
import { Playlist } from '@/models/Playlist';
import TrackFilters from '@/playlists/components/TrackFilters.vue';
import TrackTable from '@/playlists/components/TrackTable.vue';
import { usePlaylistDetailStore } from '@/playlists/stores/usePlaylistDetailStore';
import { PlaylistRepository } from '@/repositories/PlaylistRepository';
import { makeBatch, makePlaylist, makeTrackData } from '@/tests/fixtures';
import { mount } from '@vue/test-utils';
import { createPinia, setActivePinia } from 'pinia';
import { createMemoryHistory, createRouter } from 'vue-router';
import { createVuetify } from 'vuetify';
import { beforeEach, describe, expect, it, vi } from 'vitest';

vi.mock('@/bootstrap', () => ({ default: { request: vi.fn() } }));

const vuetify = createVuetify();

// jsdom lacks visualViewport, which Vuetify overlays (v-snackbar) use.
vi.stubGlobal('visualViewport', { width: 1024, height: 768, offsetLeft: 0, offsetTop: 0, addEventListener: vi.fn(), removeEventListener: vi.fn() });

beforeEach(() => {
    setActivePinia(createPinia());
    vi.restoreAllMocks();
});

async function loadStore(tracks = [
    makeTrackData({ id: 'a', title: 'Alpha' }),
    makeTrackData({ id: 'b', title: 'Beta', artists: ['Other'] }),
]) {
    vi.spyOn(PlaylistRepository.prototype, 'getPlaylist').mockResolvedValue(makePlaylist());
    vi.spyOn(PlaylistRepository.prototype, 'getTrackBatch').mockResolvedValue(makeBatch(tracks, tracks.length, null));
    const store = usePlaylistDetailStore();
    await store.load('p1');

    return store;
}

describe('PlaylistCard', () => {
    it('links to the playlist detail screen instead of Spotify', async () => {
        const router = createRouter({
            history: createMemoryHistory(),
            routes: [{ path: '/playlists/:id', name: 'playlist-detail', component: { template: '<div />' } }],
        });
        const playlist = new Playlist({
            id: 'p1', name: 'Mix', description: null, imageUrl: null, trackCount: 1, owner: null,
            isPublic: true, url: 'https://open.spotify.com/playlist/p1',
        });

        const wrapper = mount(PlaylistCard, { props: { playlist }, global: { plugins: [vuetify, router] } });

        expect(wrapper.find('a').attributes('href')).toBe('/playlists/p1');
    });
});

describe('TrackTable', () => {
    it('shows tracks with checkboxes and the duplicates button', async () => {
        await loadStore();

        const wrapper = mount(TrackTable, { global: { plugins: [vuetify] } });

        expect(wrapper.get('[data-testid="track-count"]').text()).toContain('2 of 2');
        expect(wrapper.findAll('input[type="checkbox"]').length).toBeGreaterThanOrEqual(3);
        expect(wrapper.get('[data-testid="find-duplicates"]').text()).toBe('Find duplicates');
    });

    it('shows only duplicates after clicking the button', async () => {
        await loadStore([
            makeTrackData({ id: 'a', title: 'Alpha' }),
            makeTrackData({ id: 'a', title: 'Alpha' }),
            makeTrackData({ id: 'b', title: 'Beta', artists: ['Other'] }),
        ]);
        const wrapper = mount(TrackTable, { global: { plugins: [vuetify] } });

        await wrapper.get('[data-testid="find-duplicates"]').trigger('click');

        expect(wrapper.get('[data-testid="track-count"]').text()).toContain('2 of 3');
    });

    it('disables the duplicates button while songs are still loading', async () => {
        const store = await loadStore();
        store.loading = true;
        const wrapper = mount(TrackTable, { global: { plugins: [vuetify] } });

        expect(wrapper.get('[data-testid="find-duplicates"]').attributes('disabled')).toBeDefined();
    });

    it('keeps all tracks when there are no duplicates', async () => {
        const store = await loadStore();
        const wrapper = mount(TrackTable, { global: { plugins: [vuetify] } });

        await wrapper.get('[data-testid="find-duplicates"]').trigger('click');

        expect(store.duplicatesOnly).toBe(false);
    });
});

describe('TrackFilters', () => {
    it('writes the search term to the store', async () => {
        const store = await loadStore();
        const wrapper = mount(TrackFilters, { global: { plugins: [vuetify] } });

        await wrapper.get('[data-testid="track-search"] input').setValue('beta');

        expect(store.search).toBe('beta');
        expect(store.filteredTracks).toHaveLength(1);
    });
});
