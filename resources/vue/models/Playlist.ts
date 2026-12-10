import { Model } from '@/models/Model';
import type { PlaylistData } from '@/types/api';

/** Reserved ID of the virtual playlist with the user's saved tracks (see the backend PlaylistDetailServiceInterface). */
export const LIKED_SONGS_ID = 'liked';

export class Playlist extends Model<PlaylistData> {
    get isLikedSongs(): boolean {
        return this.attributes.id === LIKED_SONGS_ID;
    }

    get id(): string | null {
        return this.attributes.id;
    }

    get name(): string {
        return this.attributes.name;
    }

    get description(): string | null {
        return this.attributes.description;
    }

    get imageUrl(): string | null {
        return this.attributes.imageUrl;
    }

    get trackCount(): number {
        return this.attributes.trackCount;
    }

    get owner(): string | null {
        return this.attributes.owner;
    }

    get isPublic(): boolean {
        return this.attributes.isPublic;
    }

    get url(): string | null {
        return this.attributes.url;
    }
}
