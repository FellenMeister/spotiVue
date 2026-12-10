<script setup lang="ts">
import { usePlaylistDetailStore } from '@/playlists/stores/usePlaylistDetailStore';
import { storeToRefs } from 'pinia';

const store = usePlaylistDetailStore();
const { search, selectedGenres, selectedDecades, selectedMoods, genreOptions, decadeOptions, moodOptions } =
    storeToRefs(store);
</script>

<template>
    <v-row dense>
        <v-col cols="12" md="3">
            <v-text-field
                v-model="search"
                clearable
                data-testid="track-search"
                density="comfortable"
                hide-details
                label="Search songs"
                prepend-inner-icon="mdi-magnify"
                variant="outlined"
            />
        </v-col>
        <v-col cols="12" md="3">
            <v-select
                v-model="selectedGenres"
                chips
                clearable
                closable-chips
                data-testid="filter-genre"
                density="comfortable"
                hide-details
                :items="genreOptions"
                label="Genre"
                multiple
                variant="outlined"
            />
        </v-col>
        <v-col cols="12" md="3">
            <v-select
                v-model="selectedDecades"
                chips
                clearable
                closable-chips
                data-testid="filter-decade"
                density="comfortable"
                hide-details
                :items="decadeOptions"
                label="Decade"
                multiple
                variant="outlined"
            />
        </v-col>
        <v-col cols="12" md="3">
            <v-select
                v-model="selectedMoods"
                chips
                clearable
                closable-chips
                data-testid="filter-mood"
                density="comfortable"
                hide-details
                :items="moodOptions"
                label="Mood"
                multiple
                variant="outlined"
            />
        </v-col>
    </v-row>
</template>
