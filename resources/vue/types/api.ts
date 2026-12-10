/** Shapes returned by the Laravel backend (see app/Modules/Dashboard/Transformers). */

export interface AuthStatusData {
    authenticated: boolean;
}

export interface ProfileData {
    id: string | null;
    displayName: string | null;
    email: string | null;
    country: string | null;
    product: string | null;
    followers: number | null;
    imageUrl: string | null;
    profileUrl: string | null;
}

export interface PlaylistData {
    id: string | null;
    name: string;
    description: string | null;
    imageUrl: string | null;
    trackCount: number;
    owner: string | null;
    isPublic: boolean;
    url: string | null;
}

export interface TrackData {
    id: string;
    title: string;
    artists: string[];
    album: string | null;
    imageUrl: string | null;
    durationMs: number;
    releaseYear: number | null;
    decade: string | null;
    genres: string[];
    moods: string[];
    url: string | null;
    addedAt: string | null;
}

export interface TrackBatchData {
    tracks: TrackData[];
    total: number;
    /** Offset of the next batch, null when this was the last one. */
    nextOffset: number | null;
}
