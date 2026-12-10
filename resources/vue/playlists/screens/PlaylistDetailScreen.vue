<script setup lang="ts">
import { useAuthStore } from '@/auth/stores/useAuthStore';
import TrackFilters from '@/playlists/components/TrackFilters.vue';
import TrackTable from '@/playlists/components/TrackTable.vue';
import { usePlaylistDetailStore } from '@/playlists/stores/usePlaylistDetailStore';
import { storeToRefs } from 'pinia';
import { onMounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';

const route = useRoute();
const router = useRouter();
const authStore = useAuthStore();
const playlistDetailStore = usePlaylistDetailStore();
const { playlist, loading, error, progress, tracks, total } = storeToRefs(playlistDetailStore);

function playlistId(): string {
    return String(route.params.id);
}

// A 401 from the backend marks the session as ended: send the user back to the login screen.
watch(
    () => authStore.authenticated,
    (authenticated) => {
        if (authenticated === false) {
            router.replace({ name: 'login' });
        }
    },
);

watch(playlistId, (id) => playlistDetailStore.load(id));

onMounted(() => playlistDetailStore.load(playlistId()));
</script>

<template>
    <v-container class="py-8" max-width="1400">
        <v-btn
            class="mb-4"
            prepend-icon="mdi-arrow-left"
            :to="{ name: 'dashboard' }"
            variant="text"
        >
            Back to playlists
        </v-btn>

        <v-alert v-if="error" class="mb-6" data-testid="playlist-error" type="error" variant="tonal">
            {{ error }}
            <template #append>
                <v-btn variant="text" @click="playlistDetailStore.retry(playlistId())">
                    Retry
                </v-btn>
            </template>
        </v-alert>

        <v-progress-linear v-if="loading && playlist === null" class="mb-6" color="primary" indeterminate />

        <template v-if="playlist">
            <div class="d-flex flex-wrap align-center ga-4 mb-6">
                <div>
                    <h1 class="text-h4 font-weight-bold" data-testid="playlist-title">
                        {{ playlist.name }}
                    </h1>
                    <div v-if="playlist.owner" class="text-medium-emphasis">
                        by {{ playlist.owner }}
                    </div>
                </div>
                <v-spacer />
                <v-btn
                    v-if="playlist.url"
                    :href="playlist.url"
                    prepend-icon="mdi-open-in-new"
                    rel="noopener"
                    target="_blank"
                    variant="outlined"
                >
                    Open in Spotify
                </v-btn>
            </div>

            <div v-if="loading" class="mb-6" data-testid="loading-progress">
                <v-progress-linear color="primary" height="8" :model-value="progress" rounded />
                <div class="text-caption text-medium-emphasis mt-1">
                    Loading songs… {{ progress }}% ({{ tracks.length }} of {{ total }})
                </div>
            </div>

            <track-filters class="mb-4" />
            <track-table />
        </template>
    </v-container>
</template>
