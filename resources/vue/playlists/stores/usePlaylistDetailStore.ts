import { useAuthStore } from '@/auth/stores/useAuthStore';
import type { Playlist } from '@/models/Playlist';
import type { Track } from '@/models/Track';
import { PlaylistRepository } from '@/repositories/PlaylistRepository';
import { isAxiosError } from 'axios';
import { defineStore } from 'pinia';
import { computed, ref, shallowRef } from 'vue';

const playlistRepository = new PlaylistRepository();

function uniqueSorted(values: string[]): string[] {
    return [...new Set(values)].sort((a, b) => a.localeCompare(b));
}

export const usePlaylistDetailStore = defineStore('playlistDetail', () => {
    // shallowRef: models are class instances and must not be made deeply reactive.
    const playlist = shallowRef<Playlist | null>(null);
    const tracks = shallowRef<Track[]>([]);
    /** True while the playlist info or any batch of tracks is being fetched. */
    const loading = ref(false);
    const error = ref<string | null>(null);
    /** Total number of tracks as reported by the backend (0 until the first batch arrived). */
    const total = ref(0);
    /** Offset of the next batch to fetch, null when everything is loaded. */
    const nextOffset = ref<number | null>(0);
    let loadId = 0;

    const search = ref('');
    const selectedGenres = ref<string[]>([]);
    const selectedDecades = ref<string[]>([]);
    const selectedMoods = ref<string[]>([]);
    const duplicatesOnly = ref(false);
    /** Row keys (see Track.key) of the checked tracks. */
    const selectedKeys = ref<string[]>([]);

    const progress = computed<number>(() => {
        if (nextOffset.value === null) {
            return 100;
        }

        return total.value === 0 ? 0 : Math.min(99, Math.floor((tracks.value.length / total.value) * 100));
    });
    const fullyLoaded = computed<boolean>(() => playlist.value !== null && nextOffset.value === null);

    const genreOptions = computed<string[]>(() => uniqueSorted(tracks.value.flatMap((track) => track.genres)));
    const decadeOptions = computed<string[]>(() => uniqueSorted(tracks.value.flatMap((track) => track.decade ?? [])));
    const moodOptions = computed<string[]>(() => uniqueSorted(tracks.value.flatMap((track) => track.moods)));

    /** Keys of all tracks that occur more than once: same track ID, or same title and primary artist. */
    const duplicateKeys = computed<Set<string>>(() => {
        const groups = [
            ...groupBy(tracks.value, (track) => track.id),
            ...groupBy(tracks.value, (track) => track.duplicateKey),
        ];
        const keys = new Set<string>();

        for (const group of groups) {
            if (group.length > 1) {
                group.forEach((track) => keys.add(track.key));
            }
        }

        return keys;
    });

    const filteredTracks = computed<Track[]>(() => {
        const term = search.value.trim().toLowerCase();

        return tracks.value.filter((track) => {
            if (duplicatesOnly.value && !duplicateKeys.value.has(track.key)) {
                return false;
            }

            if (selectedGenres.value.length > 0 && !selectedGenres.value.some((genre) => track.genres.includes(genre))) {
                return false;
            }

            if (selectedDecades.value.length > 0 && (track.decade === null || !selectedDecades.value.includes(track.decade))) {
                return false;
            }

            if (selectedMoods.value.length > 0 && !selectedMoods.value.some((mood) => track.moods.includes(mood))) {
                return false;
            }

            if (term === '') {
                return true;
            }

            return [track.title, track.artistsLabel, track.album ?? '', ...track.genres]
                .some((value) => value.toLowerCase().includes(term));
        });
    });

    function groupBy(items: Track[], keyOf: (track: Track) => string): Track[][] {
        const groups = new Map<string, Track[]>();

        for (const item of items) {
            groups.set(keyOf(item), [...(groups.get(keyOf(item)) ?? []), item]);
        }

        return [...groups.values()];
    }

    function resetFilters(): void {
        search.value = '';
        selectedGenres.value = [];
        selectedDecades.value = [];
        selectedMoods.value = [];
        duplicatesOnly.value = false;
    }

    /** Fetch the remaining batches one by one; tracks that are already fetched stay visible. */
    async function loadBatches(id: string, currentLoad: number): Promise<void> {
        while (nextOffset.value !== null) {
            const batch = await playlistRepository.getTrackBatch(id, nextOffset.value);

            if (currentLoad !== loadId) {
                return; // A newer load() replaced this one.
            }

            tracks.value = [...tracks.value, ...batch.tracks];
            total.value = batch.total;
            nextOffset.value = batch.nextOffset;
        }
    }

    async function run(id: string, currentLoad: number, withInfo: boolean): Promise<void> {
        loading.value = true;
        error.value = null;

        try {
            if (withInfo) {
                const info = await playlistRepository.getPlaylist(id);

                if (currentLoad !== loadId) {
                    return;
                }

                playlist.value = info;
            }

            await loadBatches(id, currentLoad);
        } catch (exception) {
            if (currentLoad !== loadId) {
                return;
            }

            if (isAxiosError(exception) && exception.response?.status === 401) {
                useAuthStore().markUnauthenticated();
            }

            error.value = 'Could not load this playlist. Please try again.';
        } finally {
            if (currentLoad === loadId) {
                loading.value = false;
            }
        }
    }

    async function load(id: string): Promise<void> {
        loadId += 1;
        playlist.value = null;
        tracks.value = [];
        total.value = 0;
        nextOffset.value = 0;
        selectedKeys.value = [];
        resetFilters();

        await run(id, loadId, true);
    }

    /** Continue after an error with the batch that failed, keeping what is already loaded. */
    async function retry(id: string): Promise<void> {
        await run(id, loadId, playlist.value === null);
    }

    return {
        playlist,
        loading,
        error,
        total,
        progress,
        fullyLoaded,
        search,
        selectedGenres,
        selectedDecades,
        selectedMoods,
        duplicatesOnly,
        selectedKeys,
        tracks,
        genreOptions,
        decadeOptions,
        moodOptions,
        duplicateKeys,
        filteredTracks,
        resetFilters,
        load,
        retry,
    };
});
