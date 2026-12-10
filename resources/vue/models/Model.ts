/**
 * Base class for all models: wraps the typed raw attributes returned by the backend.
 */
export abstract class Model<T extends object> {
    constructor(protected readonly attributes: T) {}

    toJSON(): T {
        return { ...this.attributes };
    }
}
