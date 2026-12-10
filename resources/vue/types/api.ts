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
