<script setup lang="ts">
import type { Profile } from '@/models/Profile';

defineProps<{
    profile: Profile;
}>();
</script>

<template>
    <v-card elevation="4" rounded="xl">
        <v-card-text class="d-flex flex-column align-center text-center">
            <v-avatar class="mb-4" color="surface-variant" size="112">
                <v-img v-if="profile.imageUrl" :alt="profile.displayName" :src="profile.imageUrl" />
                <v-icon v-else icon="mdi-account" size="64" />
            </v-avatar>

            <h2 class="text-h5 font-weight-bold" data-testid="profile-name">
                {{ profile.displayName }}
            </h2>
            <p v-if="profile.email" class="text-medium-emphasis">
                {{ profile.email }}
            </p>

            <div class="d-flex flex-wrap ga-2 justify-center mt-4">
                <v-chip v-if="profile.product" :color="profile.isPremium ? 'primary' : undefined" label>
                    {{ profile.product }}
                </v-chip>
                <v-chip v-if="profile.country" label prepend-icon="mdi-earth">
                    {{ profile.country }}
                </v-chip>
                <v-chip v-if="profile.followers !== null" label prepend-icon="mdi-account-group">
                    {{ profile.followers }} followers
                </v-chip>
            </div>
        </v-card-text>

        <v-card-actions v-if="profile.profileUrl">
            <v-btn
                block
                color="primary"
                :href="profile.profileUrl"
                prepend-icon="mdi-open-in-new"
                target="_blank"
                variant="tonal"
            >
                Open in Spotify
            </v-btn>
        </v-card-actions>
    </v-card>
</template>
