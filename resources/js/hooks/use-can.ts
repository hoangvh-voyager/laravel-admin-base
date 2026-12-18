import { usePage } from '@inertiajs/react';

/**
 * Checks the signed-in user's permissions, for showing or hiding UI.
 * The server checks every request again, so this never grants access.
 */
export function useCan() {
    const { auth } = usePage().props;

    const can = (permission: string): boolean =>
        auth.permissions?.includes(permission) ?? false;

    const hasRole = (role: string): boolean =>
        auth.roles?.includes(role) ?? false;

    return { can, hasRole };
}
