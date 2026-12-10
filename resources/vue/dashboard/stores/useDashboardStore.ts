import { useAuthStore } from '@/auth/stores/useAuthStore';
import type { Playlist } from '@/models/Playlist';
import type { Profile } from '@/models/Profile';
import { DashboardRepository } from '@/repositories/DashboardRepository';
import { isAxiosError } from 'axios';
import { defineStore } from 'pinia';
import { ref, shallowRef } from 'vue';

const dashboardRepository = new DashboardRepository();

export const useDashboardStore = defineStore('dashboard', () => {
    // shallowRef: models are class instances and must not be made deeply reactive.
    const profile = shallowRef<Profile | null>(null);
    const playlists = shallowRef<Playlist[]>([]);
    const loading = ref(false);
    const error = ref<string | null>(null);

    async function load(): Promise<void> {
        loading.value = true;
        error.value = null;

        try {
            [profile.value, playlists.value] = await Promise.all([
                dashboardRepository.getProfile(),
                dashboardRepository.getPlaylists(),
            ]);
        } catch (exception) {
            if (isAxiosError(exception) && exception.response?.status === 401) {
                useAuthStore().markUnauthenticated();
            }

            error.value = 'Could not load your Spotify data. Please try again.';
        } finally {
            loading.value = false;
        }
    }

    return { profile, playlists, loading, error, load };
});
