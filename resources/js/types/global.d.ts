import type { route as ziggyRoute } from 'ziggy-js';

declare global {
    function route(
        name?: string,
        params?: Record<string, unknown> | unknown,
        absolute?: boolean,
    ): string;
    const route: typeof ziggyRoute;
}

export {};
