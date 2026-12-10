import { Playlist } from '@/models/Playlist';
import { Profile } from '@/models/Profile';
import type { PlaylistData, ProfileData } from '@/types/api';
import { describe, expect, it } from 'vitest';

const profileData: ProfileData = {
    id: 'leslie',
    displayName: null,
    email: null,
    country: 'NL',
    product: 'premium',
    followers: 3,
    imageUrl: null,
    profileUrl: null,
};

const playlistData: PlaylistData = {
    id: 'p1',
    name: 'Chill',
    description: null,
    imageUrl: null,
    trackCount: 12,
    owner: 'Leslie',
    isPublic: true,
    url: 'https://open.spotify.com/playlist/p1',
};

describe('Profile', () => {
    it('falls back to the id when there is no display name', () => {
        expect(new Profile(profileData).displayName).toBe('leslie');
    });

    it('knows whether the user has premium', () => {
        expect(new Profile(profileData).isPremium).toBe(true);
        expect(new Profile({ ...profileData, product: 'free' }).isPremium).toBe(false);
    });

    it('serializes back to its raw data', () => {
        expect(new Profile(profileData).toJSON()).toEqual(profileData);
    });
});

describe('Playlist', () => {
    it('exposes the raw attributes', () => {
        const playlist = new Playlist(playlistData);

        expect(playlist.name).toBe('Chill');
        expect(playlist.trackCount).toBe(12);
        expect(playlist.isPublic).toBe(true);
        expect(playlist.toJSON()).toEqual(playlistData);
    });
});

describe('Playlist liked songs', () => {
    it('recognizes the reserved liked songs id', () => {
        expect(new Playlist({ ...playlistData, id: 'liked' }).isLikedSongs).toBe(true);
        expect(new Playlist(playlistData).isLikedSongs).toBe(false);
    });
});
