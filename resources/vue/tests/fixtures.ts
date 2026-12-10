import { Playlist } from '@/models/Playlist';
import { Track } from '@/models/Track';
import type { TrackBatch } from '@/repositories/PlaylistRepository';
import type { TrackData } from '@/types/api';

export function makeTrackData(overrides: Partial<TrackData> = {}): TrackData {
    return {
        id: 't1',
        title: 'Song',
        artists: ['Artist'],
        album: 'Album',
        imageUrl: null,
        durationMs: 185000,
        releaseYear: 1994,
        decade: '1990s',
        genres: ['rock'],
        moods: ['energetic'],
        url: null,
        addedAt: null,
        ...overrides,
    };
}

export function makeTracks(tracks: TrackData[], offset = 0): Track[] {
    return tracks.map((track, index) => new Track(track, offset + index));
}

export function makePlaylist(name = 'Mix'): Playlist {
    return new Playlist({
        id: 'p1', name, description: null, imageUrl: null, trackCount: 0, owner: 'Leslie', isPublic: true, url: null,
    });
}

export function makeBatch(tracks: TrackData[], total: number, nextOffset: number | null, offset = 0): TrackBatch {
    return { tracks: makeTracks(tracks, offset), total, nextOffset };
}
