<script setup lang="ts">
import PlaylistCard from '@/dashboard/components/PlaylistCard.vue';
import type { Playlist } from '@/models/Playlist';
import { computed, ref } from 'vue';

const props = defineProps<{
    playlists: Playlist[];
}>();

const search = ref('');

const filteredPlaylists = computed<Playlist[]>(() => {
    const term = search.value.trim().toLowerCase();

    if (term === '') {
        return props.playlists;
    }

    return props.playlists.filter((playlist) => playlist.name.toLowerCase().includes(term));
});
</script>

<template>
    <div>
        <div class="d-flex flex-wrap align-center ga-4 mb-4">
            <h2 class="text-h5 font-weight-bold">
                Your playlists
                <span class="text-medium-emphasis" data-testid="playlist-count">({{ playlists.length }})</span>
            </h2>
            <v-spacer />
            <v-text-field
                v-model="search"
                clearable
                density="compact"
                hide-details
                label="Search playlists"
                max-width="320"
                prepend-inner-icon="mdi-magnify"
                variant="outlined"
            />
        </div>

        <v-row v-if="filteredPlaylists.length > 0">
            <v-col
                v-for="(playlist, index) in filteredPlaylists"
                :key="playlist.id ?? index"
                cols="6"
                lg="3"
                md="4"
                xl="2"
            >
                <playlist-card :playlist="playlist" />
            </v-col>
        </v-row>
        <v-alert v-else data-testid="no-playlists" type="info" variant="tonal">
            No playlists found.
        </v-alert>
    </div>
</template>
