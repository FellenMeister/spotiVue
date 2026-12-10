import { AuthRepository } from '@/repositories/AuthRepository';
import { defineStore } from 'pinia';
import { ref } from 'vue';

const authRepository = new AuthRepository();

export const useAuthStore = defineStore('auth', () => {
    /** null = not checked yet */
    const authenticated = ref<boolean | null>(null);

    async function fetchStatus(force = false): Promise<boolean> {
        if (authenticated.value === null || force) {
            try {
                authenticated.value = await authRepository.getStatus();
            } catch {
                authenticated.value = false;
            }
        }

        return authenticated.value === true;
    }

    function login(): void {
        window.location.assign(authRepository.loginUrl);
    }

    async function logout(): Promise<void> {
        try {
            await authRepository.logout();
        } finally {
            authenticated.value = false;
        }
    }

    function markUnauthenticated(): void {
        authenticated.value = false;
    }

    return { authenticated, fetchStatus, login, logout, markUnauthenticated };
});
