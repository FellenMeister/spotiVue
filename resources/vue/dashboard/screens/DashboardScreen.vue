<script setup lang="ts">
import { useAuthStore } from '@/auth/stores/useAuthStore';
import PlaylistGrid from '@/dashboard/components/PlaylistGrid.vue';
import ProfileCard from '@/dashboard/components/ProfileCard.vue';
import { useDashboardStore } from '@/dashboard/stores/useDashboardStore';
import { storeToRefs } from 'pinia';
import { onMounted, watch } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const authStore = useAuthStore();
const dashboardStore = useDashboardStore();
const { profile, playlists, loading, error } = storeToRefs(dashboardStore);

// A 401 from the backend marks the session as ended: send the user back to the login screen.
watch(
    () => authStore.authenticated,
    (authenticated) => {
        if (authenticated === false) {
            router.replace({ name: 'login' });
        }
    },
);

onMounted(() => dashboardStore.load());
</script>

<template>
    <v-container class="py-8" max-width="1400">
        <v-alert v-if="error" class="mb-6" data-testid="dashboard-error" type="error" variant="tonal">
            {{ error }}
            <template #append>
                <v-btn variant="text" @click="dashboardStore.load()">
                    Retry
                </v-btn>
            </template>
        </v-alert>

        <v-progress-linear v-if="loading" class="mb-6" color="primary" indeterminate />

        <v-row>
            <v-col cols="12" md="4" lg="3">
                <profile-card v-if="profile" :profile="profile" />
                <v-skeleton-loader v-else-if="loading" type="card" />
            </v-col>
            <v-col cols="12" md="8" lg="9">
                <playlist-grid v-if="profile" :playlists="playlists" />
                <v-skeleton-loader v-else-if="loading" type="card, card" />
            </v-col>
        </v-row>
    </v-container>
</template>
