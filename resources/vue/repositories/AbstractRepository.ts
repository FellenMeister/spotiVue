import axios from '@/bootstrap';
import type { AxiosRequestConfig } from 'axios';

export type HttpMethod = 'get' | 'post' | 'put' | 'patch' | 'delete';

/**
 * Base class for all repositories: performs the actual call to the backend.
 */
export abstract class AbstractRepository {
    /**
     * @param url Backend endpoint.
     * @param method HTTP method, defaults to get.
     * @param data Query parameters for get, request body otherwise.
     */
    protected async call<T>(url: string, method: HttpMethod = 'get', data: Record<string, unknown> = {}): Promise<T> {
        const config: AxiosRequestConfig = { url, method };

        if (method === 'get') {
            config.params = data;
        } else {
            config.data = data;
        }

        const response = await axios.request<T>(config);

        return response.data;
    }
}
