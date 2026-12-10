<script setup lang="ts">
import type { Playlist } from '@/models/Playlist';

defineProps<{
    playlist: Playlist;
}>();
</script>

<template>
    <v-card
        class="h-100"
        :href="playlist.url ?? undefined"
        rounded="lg"
        target="_blank"
    >
        <v-img v-if="playlist.imageUrl" aspect-ratio="1" cover :src="playlist.imageUrl" />
        <v-sheet
            v-else
            aspect-ratio="1"
            class="d-flex align-center justify-center"
            color="surface-variant"
        >
            <v-icon icon="mdi-music-note" size="64" />
        </v-sheet>

        <v-card-title class="text-subtitle-1" data-testid="playlist-name">
            {{ playlist.name }}
        </v-card-title>
        <v-card-subtitle v-if="playlist.owner">
            by {{ playlist.owner }}
        </v-card-subtitle>

        <v-card-text class="d-flex ga-2">
            <v-chip label size="small">
                {{ playlist.trackCount }} tracks
            </v-chip>
            <v-chip label size="small">
                {{ playlist.isPublic ? 'Public' : 'Private' }}
            </v-chip>
        </v-card-text>
    </v-card>
</template>
