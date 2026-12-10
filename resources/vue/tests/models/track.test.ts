import { makeTrackData, makeTracks } from '@/tests/fixtures';
import { describe, expect, it } from 'vitest';

describe('Track', () => {
    it('gives repeated tracks a unique key and formats the duration', () => {
        const [first, second] = makeTracks([makeTrackData(), makeTrackData()]);

        expect(first.key).not.toBe(second.key);
        expect(first.durationLabel).toBe('3:05');
        expect(first.artistsLabel).toBe('Artist');
    });

    it('normalizes the duplicate key', () => {
        const [track] = makeTracks([makeTrackData({ title: 'Hello, World!', artists: ['The Band'] })]);

        expect(track.duplicateKey).toBe('helloworld|theband');
    });
});
