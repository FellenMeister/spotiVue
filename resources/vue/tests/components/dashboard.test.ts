import PlaylistGrid from '@/dashboard/components/PlaylistGrid.vue';
import ProfileCard from '@/dashboard/components/ProfileCard.vue';
import { Playlist } from '@/models/Playlist';
import { Profile } from '@/models/Profile';
import { mount } from '@vue/test-utils';
import { createVuetify } from 'vuetify';
import { describe, expect, it } from 'vitest';

const global = { plugins: [createVuetify()] };

function makePlaylist(id: string, name: string): Playlist {
    return new Playlist({
        id, name, description: null, imageUrl: null, trackCount: 5, owner: 'Leslie', isPublic: true, url: null,
    });
}

describe('ProfileCard', () => {
    it('shows the display name', () => {
        const profile = new Profile({
            id: 'leslie', displayName: 'Leslie', email: 'l@example.test', country: 'NL',
            product: 'premium', followers: 3, imageUrl: null, profileUrl: null,
        });

        const wrapper = mount(ProfileCard, { props: { profile }, global });

        expect(wrapper.get('[data-testid="profile-name"]').text()).toBe('Leslie');
        expect(wrapper.text()).toContain('l@example.test');
    });
});

describe('PlaylistGrid', () => {
    it('lists all playlists with their count', () => {
        const playlists = [makePlaylist('1', 'Chill'), makePlaylist('2', 'Focus')];

        const wrapper = mount(PlaylistGrid, { props: { playlists }, global });

        expect(wrapper.findAll('[data-testid="playlist-name"]')).toHaveLength(2);
        expect(wrapper.get('[data-testid="playlist-count"]').text()).toBe('(2)');
    });

    it('shows a message when there are no playlists', () => {
        const wrapper = mount(PlaylistGrid, { props: { playlists: [] }, global });

        expect(wrapper.find('[data-testid="no-playlists"]').exists()).toBe(true);
    });
});

describe('PlaylistCard cover', () => {
    it('shows a heart cover for the liked songs playlist only', () => {
        const liked = mount(PlaylistGrid, { props: { playlists: [makePlaylist('liked', 'Liked Songs')] }, global });
        const regular = mount(PlaylistGrid, { props: { playlists: [makePlaylist('1', 'Chill')] }, global });

        expect(liked.find('[data-testid="liked-songs-cover"]').exists()).toBe(true);
        expect(regular.find('[data-testid="liked-songs-cover"]').exists()).toBe(false);
    });
});
