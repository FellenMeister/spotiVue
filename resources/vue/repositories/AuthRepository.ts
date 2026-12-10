import { AbstractRepository } from '@/repositories/AbstractRepository';
import type { AuthStatusData } from '@/types/api';

export class AuthRepository extends AbstractRepository {
    /** Full page navigation target that starts the Spotify login. */
    readonly loginUrl = '/api/auth/spotify/redirect';

    async getStatus(): Promise<boolean> {
        const status = await this.call<AuthStatusData>('/api/auth/status');

        return status.authenticated;
    }

    async logout(): Promise<void> {
        await this.call<void>('/api/auth/logout', 'post');
    }
}
