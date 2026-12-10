import { Playlist } from '@/models/Playlist';
import { Track } from '@/models/Track';
import { AbstractRepository } from '@/repositories/AbstractRepository';
import type { PlaylistData, TrackBatchData } from '@/types/api';

export interface TrackBatch {
    tracks: Track[];
    total: number;
    nextOffset: number | null;
}

export class PlaylistRepository extends AbstractRepository {
    async getPlaylist(id: string): Promise<Playlist> {
        return new Playlist(await this.call<PlaylistData>(this.url(id)));
    }

    /** Fetch one batch of tracks, starting at the given offset. */
    async getTrackBatch(id: string, offset: number): Promise<TrackBatch> {
        const batch = await this.call<TrackBatchData>(`${this.url(id)}/tracks`, 'get', { offset });

        return {
            tracks: batch.tracks.map((track, index) => new Track(track, offset + index)),
            total: batch.total,
            nextOffset: batch.nextOffset,
        };
    }

    private url(id: string): string {
        return `/api/dashboard/playlists/${encodeURIComponent(id)}`;
    }
}
