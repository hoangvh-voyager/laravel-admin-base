import type { InertiaLinkProps } from '@inertiajs/react';
import type { LucideIcon } from 'lucide-react';

export type BreadcrumbItem = {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
};

export type NavItem = {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon?: LucideIcon | null;
    isActive?: boolean;
};

/** A sidebar link that an enabled module declares in its module.json. */
export type ModuleNavItem = {
    title: string;
    href: string;
    icon: string | null;
};

/** One sidebar section built by the server from the enabled modules. */
export type ModuleNavGroup = {
    label: string;
    items: ModuleNavItem[];
};
