<script setup lang="ts">
import { useAuthStore } from '@/auth/stores/useAuthStore';
import { useRouter } from 'vue-router';

const router = useRouter();
const authStore = useAuthStore();

async function logout(): Promise<void> {
    await authStore.logout();
    await router.push({ name: 'logged-out' });
}
</script>

<template>
    <v-app>
        <v-app-bar color="surface" elevation="2">
            <v-app-bar-title>
                <v-icon class="mr-2" color="primary" icon="mdi-spotify" />
                SpotiVue
            </v-app-bar-title>
            <template v-if="authStore.authenticated" #append>
                <v-btn data-testid="logout-button" prepend-icon="mdi-logout" @click="logout">
                    Log out
                </v-btn>
            </template>
        </v-app-bar>
        <v-main>
            <router-view />
        </v-main>
    </v-app>
</template>
