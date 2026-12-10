<script setup lang="ts">
import { usePlaylistDetailStore } from '@/playlists/stores/usePlaylistDetailStore';
import { storeToRefs } from 'pinia';
import { ref } from 'vue';
import type { DataTableHeader } from 'vuetify';

const store = usePlaylistDetailStore();
const { filteredTracks, tracks, selectedKeys, duplicatesOnly, duplicateKeys, loading } = storeToRefs(store);

const noDuplicatesMessage = ref(false);

const headers: DataTableHeader[] = [
    { title: 'Title', key: 'title' },
    { title: 'Artist', key: 'artistsLabel' },
    { title: 'Album', key: 'album' },
    { title: 'Decade', key: 'decade' },
    { title: 'Genres', key: 'genres', sortable: false },
    { title: 'Moods', key: 'moods', sortable: false },
    { title: 'Duration', key: 'durationMs', align: 'end' },
];

function toggleDuplicates(): void {
    if (duplicatesOnly.value) {
        duplicatesOnly.value = false;

        return;
    }

    if (duplicateKeys.value.size === 0) {
        noDuplicatesMessage.value = true;

        return;
    }

    duplicatesOnly.value = true;
}
</script>

<template>
    <div>
        <div class="d-flex flex-wrap align-center ga-4 mb-2">
            <span class="text-medium-emphasis" data-testid="track-count">
                {{ filteredTracks.length }} of {{ tracks.length }} songs
            </span>
            <span v-if="selectedKeys.length > 0" data-testid="selected-count">
                {{ selectedKeys.length }} selected
            </span>
            <v-spacer />
            <v-btn
                data-testid="find-duplicates"
                :disabled="loading"
                :prepend-icon="duplicatesOnly ? 'mdi-filter-remove' : 'mdi-content-duplicate'"
                :variant="duplicatesOnly ? 'flat' : 'outlined'"
                :color="duplicatesOnly ? 'warning' : undefined"
                @click="toggleDuplicates"
            >
                {{ duplicatesOnly ? `Showing ${duplicateKeys.size} duplicates` : 'Find duplicates' }}
            </v-btn>
        </div>

        <v-data-table
            v-model="selectedKeys"
            data-testid="track-table"
            :headers="headers"
            item-value="key"
            :items="filteredTracks"
            :items-per-page="50"
            :row-props="({ item }) => ({ class: duplicateKeys.has(item.key) ? 'bg-surface-variant' : '' })"
            show-select
        >
            <template #[`item.title`]="{ item }">
                <a
                    v-if="item.url"
                    class="text-decoration-none text-high-emphasis"
                    :href="item.url"
                    rel="noopener"
                    target="_blank"
                >{{ item.title }}</a>
                <span v-else>{{ item.title }}</span>
                <v-chip v-if="duplicateKeys.has(item.key)" class="ml-2" color="warning" label size="x-small">
                    duplicate
                </v-chip>
            </template>
            <template #[`item.genres`]="{ item }">
                <v-chip v-for="genre in item.genres.slice(0, 3)" :key="genre" class="mr-1" label size="x-small">
                    {{ genre }}
                </v-chip>
            </template>
            <template #[`item.moods`]="{ item }">
                <v-chip v-for="mood in item.moods" :key="mood" class="mr-1" color="primary" label size="x-small">
                    {{ mood }}
                </v-chip>
            </template>
            <template #[`item.durationMs`]="{ item }">
                {{ item.durationLabel }}
            </template>
        </v-data-table>

        <v-snackbar v-model="noDuplicatesMessage" :timeout="3000">
            No duplicates found in this playlist.
        </v-snackbar>
    </div>
</template>
