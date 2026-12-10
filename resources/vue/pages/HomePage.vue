<script setup lang="ts">
import { ref } from 'vue';

const count = ref<number>(0);
</script>

<template>
    <v-container>
        <v-card title="Welcome to SpotiVue" text="Vue 3 + Vuetify + TypeScript is ready.">
            <v-card-actions>
                <v-btn color="primary" variant="flat" @click="count++">Clicked {{ count }}x</v-btn>
            </v-card-actions>
        </v-card>
    </v-container>
</template>
