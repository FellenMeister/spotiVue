import { Model } from '@/models/Model';
import type { PlaylistData } from '@/types/api';

export class Playlist extends Model<PlaylistData> {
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
