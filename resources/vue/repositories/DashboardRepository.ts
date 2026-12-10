import { Playlist } from '@/models/Playlist';
import { Profile } from '@/models/Profile';
import { AbstractRepository } from '@/repositories/AbstractRepository';
import type { PlaylistData, ProfileData } from '@/types/api';

export class DashboardRepository extends AbstractRepository {
    async getProfile(): Promise<Profile> {
        return new Profile(await this.call<ProfileData>('/api/dashboard/profile'));
    }

    async getPlaylists(): Promise<Playlist[]> {
        const playlists = await this.call<PlaylistData[]>('/api/dashboard/playlists');

        return playlists.map((playlist) => new Playlist(playlist));
    }
}
