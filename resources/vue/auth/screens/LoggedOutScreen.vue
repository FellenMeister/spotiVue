<script setup lang="ts">
import { useRouter } from 'vue-router';

const router = useRouter();
</script>

<template>
    <v-container class="fill-height" max-width="520">
        <v-card class="pa-6 w-100 text-center" elevation="8" rounded="xl">
            <v-icon color="primary" icon="mdi-logout-variant" size="72" />
            <h1 class="text-h4 font-weight-bold mt-4">
                You are logged out
            </h1>
            <p class="text-medium-emphasis mt-2 mb-6">
                Your Spotify session has ended. See you next time!
            </p>

            <v-btn
                block
                color="primary"
                data-testid="login-again-button"
                rounded="pill"
                size="large"
                @click="router.push({ name: 'login' })"
            >
                Log in again
            </v-btn>
        </v-card>
    </v-container>
</template>
