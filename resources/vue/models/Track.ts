import { Model } from '@/models/Model';
import type { TrackData } from '@/types/api';

export class Track extends Model<TrackData> {
    /**
     * @param attributes Raw track data.
     * @param position Position in the playlist; makes the key unique when a track occurs twice.
     */
    constructor(attributes: TrackData, readonly position: number) {
        super(attributes);
    }

    /** Unique row key (the same track can occur more than once in a playlist). */
    get key(): string {
        return `${this.attributes.id}#${this.position}`;
    }

    get id(): string {
        return this.attributes.id;
    }

    get title(): string {
        return this.attributes.title;
    }

    get artists(): string[] {
        return this.attributes.artists;
    }

    get artistsLabel(): string {
        return this.attributes.artists.join(', ');
    }

    get album(): string | null {
        return this.attributes.album;
    }

    get durationMs(): number {
        return this.attributes.durationMs;
    }

    get durationLabel(): string {
        const totalSeconds = Math.round(this.attributes.durationMs / 1000);

        return `${Math.floor(totalSeconds / 60)}:${String(totalSeconds % 60).padStart(2, '0')}`;
    }

    get releaseYear(): number | null {
        return this.attributes.releaseYear;
    }

    get decade(): string | null {
        return this.attributes.decade;
    }

    get genres(): string[] {
        return this.attributes.genres;
    }

    get moods(): string[] {
        return this.attributes.moods;
    }

    get url(): string | null {
        return this.attributes.url;
    }

    /** Title + primary artist without case, punctuation and spacing, used to find duplicates. */
    get duplicateKey(): string {
        const normalize = (value: string): string => value.toLowerCase().replace(/[^\p{L}\p{N}]/gu, '');

        return `${normalize(this.attributes.title)}|${normalize(this.attributes.artists[0] ?? '')}`;
    }
}
