<script setup lang="ts">
import { useAuthStore } from '@/auth/stores/useAuthStore';
import { computed } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const authStore = useAuthStore();

const errorMessages: Record<string, string> = {
    access_denied: 'Spotify access was denied. Allow access to continue.',
    login_failed: 'Logging in with Spotify failed. Please try again.',
};

const errorMessage = computed<string | null>(() => {
    const error = route.query.error;

    if (typeof error !== 'string') {
        return null;
    }

    return errorMessages[error] ?? 'Something went wrong while logging in.';
});
</script>

<template>
    <v-container class="fill-height" max-width="520">
        <v-card class="pa-6 w-100 text-center" elevation="8" rounded="xl">
            <v-icon color="primary" icon="mdi-spotify" size="72" />
            <h1 class="text-h4 font-weight-bold mt-4">
                SpotiVue
            </h1>
            <p class="text-medium-emphasis mt-2 mb-6">
                Organize your Spotify library: categorize songs and turn them into playlists.
            </p>

            <v-alert
                v-if="errorMessage"
                class="mb-6 text-left"
                data-testid="login-error"
                type="error"
                variant="tonal"
            >
                {{ errorMessage }}
            </v-alert>

            <v-btn
                block
                color="primary"
                data-testid="login-button"
                prepend-icon="mdi-spotify"
                rounded="pill"
                size="large"
                @click="authStore.login()"
            >
                Log in with Spotify
            </v-btn>
        </v-card>
    </v-container>
</template>
