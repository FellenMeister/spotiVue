import { Model } from '@/models/Model';
import type { ProfileData } from '@/types/api';

export class Profile extends Model<ProfileData> {
    get id(): string | null {
        return this.attributes.id;
    }

    get displayName(): string {
        return this.attributes.displayName ?? this.attributes.id ?? 'Unknown user';
    }

    get email(): string | null {
        return this.attributes.email;
    }

    get country(): string | null {
        return this.attributes.country;
    }

    get product(): string | null {
        return this.attributes.product;
    }

    get followers(): number | null {
        return this.attributes.followers;
    }

    get imageUrl(): string | null {
        return this.attributes.imageUrl;
    }

    get profileUrl(): string | null {
        return this.attributes.profileUrl;
    }

    get isPremium(): boolean {
        return this.attributes.product === 'premium';
    }
}
