import type { ComponentType } from 'react';

type PageModule = { default?: ComponentType } & Record<string, unknown>;

/**
 * Core pages live in resources/js/pages. Each module keeps its own pages in
 * modules/{Name}/resources/js/pages and the server names them "Name::path",
 * for example "Users::users/index".
 */
const corePages = import.meta.glob<PageModule>('../pages/**/*.tsx');
const modulePages = import.meta.glob<PageModule>(
    '../../../modules/*/resources/js/pages/**/*.tsx',
);

export function pagePath(name: string): string {
    const [module, page] = name.includes('::')
        ? name.split('::', 2)
        : [null, name];

    return module
        ? `../../../modules/${module}/resources/js/pages/${page}.tsx`
        : `../pages/${page}.tsx`;
}

export async function resolvePage(name: string): Promise<ComponentType> {
    const path = pagePath(name);
    const loader = name.includes('::') ? modulePages[path] : corePages[path];

    if (!loader) {
        throw new Error(`Page not found: ${name}`);
    }

    const module = await loader();

    return (module.default ?? module) as ComponentType;
}
