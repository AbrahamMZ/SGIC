import type { route as ziggyRoute } from 'ziggy-js';

declare global {
    function route(
        name?: string,
        params?: Record<string, unknown> | unknown,
        absolute?: boolean,
    ): string;
}

declare module 'vue' {
    interface ComponentCustomProperties {
        route: typeof ziggyRoute;
    }
}

export {};
